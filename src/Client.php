<?php

declare(strict_types=1);

namespace Mailset;

use Mailset\Exception\InvalidRequestException;
use Mailset\Internal\CommandTable;
use Mailset\Internal\Compose;
use Mailset\Internal\Credential;
use Mailset\Internal\Curl;
use Mailset\Internal\Transport;

/**
 * A client for one credential: send mail from a mailbox your app was
 * granted, and run any of Mailset's public commands.
 *
 * ```php
 * $mailset = new Mailset\Client();  // MAILSET_KEY, else MAILSET_TOKEN, from the environment
 * $sent = $mailset->send(['from' => 'hello@example.com', 'to' => 'ana@example.org', 'subject' => 'Hi', 'text' => 'Hello.']);
 * $domains = $mailset->domains->list();
 * ```
 *
 * `MAILSET_KEY` comes from `mailset keys create --send --mailbox <address>`,
 * approved with a passkey, and can send only as that mailbox. `MAILSET_TOKEN`,
 * an API token from `mailset tokens create`, is a person's, and runs what
 * they may. Every public command is a method, grouped as the API is
 * (`$mailset->domains->add()`, `$mailset->threads->list()`); see `BaseClient`.
 * Make one client when your server starts and use it for every call. Nothing
 * is sent until you call a method.
 */
class Client extends BaseClient
{
    /** This SDK's version. */
    public const VERSION = CommandTable::VERSION;

    /** Where Mailset is, unless the credential or `MAILSET_API` says. */
    public const DEFAULT_BASE_URL = 'https://mailset.app';

    private const OPTIONS = ['key', 'token', 'baseUrl', 'org', 'timeout', 'maxRetries', 'onApproval', 'http', 'clock'];

    /** This client's key: `$mailset->key->check()` proves it works and keeps it alive. */
    public readonly Key $key;

    /** Events from your org's hook: the same as the static `Webhooks::verify`. */
    public readonly Webhooks $webhooks;

    /** Approvals for commands that need a passkey. */
    public readonly Approvals $approvals;

    /**
     * With no options, it reads `MAILSET_KEY`, else `MAILSET_TOKEN`, from the
     * environment (`getenv`, `$_ENV` or `$_SERVER`).
     *
     * @param array{
     *     key?: string,
     *     token?: string,
     *     baseUrl?: string,
     *     org?: string,
     *     timeout?: int|float,
     *     maxRetries?: int,
     *     onApproval?: callable(Approval): void,
     *     http?: callable(array{method: string, url: string, headers: array<string, string>, body: string, timeout: float}): array{status: int, headers: array<string, string>, body: string},
     *     clock?: callable(): int,
     * } $options
     *   - `key`: `MAILSET_KEY` (`msk1_…`), an app key: sends as the mailboxes
     *     its grant names. An API token works here too.
     *   - `token`: `MAILSET_TOKEN` (`mst_…`), an API token: a person's, for the
     *     commands no app key can run, such as `domains->add`.
     *   - `baseUrl`: where Mailset is. A key names its own; a token goes to
     *     https://mailset.app. `MAILSET_API` in the environment overrides both.
     *   - `org`: the org a command is about, for a person in more than one.
     *     Each call may name another.
     *   - `timeout`: how long one try of a call may take, in seconds. 30 unless
     *     told; each call may set its own. A try that runs out is tried again,
     *     and when the last one does, the call throws `TimeoutException`.
     *   - `maxRetries`: how many times a call is tried again after a network
     *     failure, a timeout or a 5xx, waiting `min(8 s, 0.5 s × 2^try)` with
     *     jitter, or what `Retry-After` asks (at most 20 s). 2 unless told; 0
     *     never; a 4xx never. Every try sends the same bytes, so a send keeps
     *     its Message-ID and Mailset sends it once: retrying is safe without
     *     an `idempotencyKey`.
     *   - `onApproval`: called when a command needs a passkey, with the
     *     `Approval` to open (or send to whoever approves); the call goes on
     *     once they do. Without it, such a command throws `PasskeyRequiredException`.
     *   - `http`: your own HTTP, for tests or a proxy: it takes the request and
     *     answers the status, headers (lowercase names) and body, or throws
     *     when no answer came: `Mailset\Exception\TimeoutException` when the
     *     try ran out of its `timeout`, any other exception for the network.
     *   - `clock`: the time every call is signed with, in ms. Only tests set it.
     * @throws InvalidRequestException When there's no credential, or it isn't one.
     */
    public function __construct(#[\SensitiveParameter] array $options = [])
    {
        foreach (array_keys($options) as $name) {
            if (!in_array($name, self::OPTIONS, true)) {
                throw new \InvalidArgumentException(sprintf(
                    '%s isn’t an option of Mailset\Client. It takes %s.',
                    var_export($name, true),
                    implode(', ', self::OPTIONS),
                ));
            }
        }
        $credential = self::credentialFrom($options);
        $base = self::nonEmpty($options['baseUrl'] ?? null)
            ?? self::env('MAILSET_API')
            ?? $credential->api
            ?? self::DEFAULT_BASE_URL;
        $timeout = $options['timeout'] ?? 30;
        $http = $options['http'] ?? new Curl();
        $clock = $options['clock'] ?? static fn (): int => (int) floor(microtime(true) * 1000);
        $onApproval = $options['onApproval'] ?? null;
        $transport = new Transport(
            credential: $credential,
            baseUrl: rtrim($base, '/'),
            timeout: is_int($timeout) || is_float($timeout) ? (float) $timeout : 30.0,
            maxRetries: max(0, (int) ($options['maxRetries'] ?? 2)),
            org: self::nonEmpty($options['org'] ?? null),
            onApproval: $onApproval === null ? null : \Closure::fromCallable($onApproval),
            http: \Closure::fromCallable($http),
            clock: \Closure::fromCallable($clock),
            sleep: static function (float $seconds): void {
                usleep((int) round($seconds * 1_000_000));
            },
            client: self::clientHeader(),
        );
        parent::__construct($transport);
        $this->key = new Key($transport);
        $this->webhooks = new Webhooks();
        $this->approvals = new Approvals($transport);
    }

    /**
     * Sends one message, and answers its receipt. A message Mailset refuses
     * throws: a `PermissionException` when this key can't send as `from`, a
     * `RateLimitException` when a limit holds it past its `deliverBy`, and so
     * on, each a `MailsetException`.
     *
     * Mail to an Apple Hide My Email address or a temporary inbox, and
     * promotional mail to someone who unsubscribed from its mailbox, isn't
     * refused: the receipt's `skipped` names each one, and it goes to
     * everyone else.
     *
     * @param array{
     *     from: string|array{name?: string|null, email: string},
     *     to: string|array{name?: string|null, email: string}|list<string|array{name?: string|null, email: string}>,
     *     cc?: string|array{name?: string|null, email: string}|list<string|array{name?: string|null, email: string}>,
     *     bcc?: string|array{name?: string|null, email: string}|list<string|array{name?: string|null, email: string}>,
     *     replyTo?: string|array{name?: string|null, email: string}|list<string|array{name?: string|null, email: string}>,
     *     subject: string,
     *     text: string,
     *     html?: string,
     *     attachments?: list<array{filename: string, contentType?: string, content?: string, base64?: string}>,
     *     headers?: array<string, string>,
     *     mode?: 'transactional'|'promotional',
     *     keepCopy?: bool,
     *     deliverBy?: \DateTimeInterface|string,
     *     idempotencyKey?: string,
     * } $message
     *   `from`, `to`, `subject` and `text` are all it needs. An address is
     *   `ana@example.com`, `Ana <ana@example.com>`, or `['name' => 'Ana', 'email' => 'ana@example.com']`.
     *   - `from`: a mailbox this key may send as.
     *   - `bcc`: never shown to anyone: Mailset takes it out before the message leaves.
     *   - `html`: a designed version. Without it, the text is wrapped in plain HTML.
     *   - `attachments`: each a `filename`, a `contentType` (application/octet-stream
     *     unless told), and its bytes as `content` or `base64`.
     *   - `headers`: extra headers, such as your own `List-Unsubscribe`. Addressing,
     *     subject, dates and MIME headers are Mailset's and can't be set here.
     *   - `mode`: `transactional` (the default): a sign-in code, a receipt, an
     *     alert. `promotional`: a newsletter, an offer, to one address in `to`;
     *     Mailset adds a one-click unsubscribe and honors it. Write
     *     `{{mailset_unsubscribe}}` where the link goes.
     *   - `keepCopy`: keep a copy in the mailbox's Sent folder. Off by default.
     *   - `deliverBy`: the latest it may go out: a `DateTimeInterface`, or a time
     *     from now such as `'30s'`, `'10m'` or `'2h'`. Mail a limit would hold
     *     past it is refused at once (`limit_reached`, with `retryAt`), and mail
     *     still waiting when it comes is dropped, never sent.
     *   - `idempotencyKey`: a name of your own for this one send, such as
     *     `receipt-8842`, so sending it again can't send it twice. After a
     *     timeout or a crash, send it again with the same key: Mailset answers
     *     the first receipt and sends nothing new. 1 to 255 characters, no line
     *     breaks; a key belongs to its `from` address.
     * @throws MailsetException When Mailset refuses it, the message can't be built, or Mailset can't be reached.
     */
    public function send(array $message): Sent
    {
        if ($message !== [] && array_is_list($message)) {
            throw Compose::refused('send takes one message. Pass a list of them to sendMany.');
        }
        $results = $this->submit([Compose::submission($message, $this->transport->now())]);
        $result = $results[0] ?? throw Transport::unreachable(command: 'messages.submitMany');
        if ($result instanceof NotSent) {
            throw $result->error;
        }

        return $result;
    }

    /**
     * Sends many messages, and answers one result each, in the same order: a
     * `Sent` receipt, or a `NotSent` with Mailset's refusal. A refusal never
     * stops the rest. Any number goes: past 100 messages, or 48 MB, they go in
     * several calls.
     *
     * It throws only when the key is refused or Mailset can't be reached
     * before anything was taken, or when two messages carry the same
     * `idempotencyKey` from the same address (`invalid_input`, before anything
     * is sent).
     *
     * @param list<array<string, mixed>> $messages Each as `send` takes it.
     * @return list<Sent|NotSent>
     * @throws MailsetException
     */
    public function sendMany(array $messages): array
    {
        if ($messages !== [] && !array_is_list($messages)) {
            throw Compose::refused('sendMany takes a list of messages. Pass one message to send.');
        }
        /** @var array<int, Sent|NotSent> $results */
        $results = [];
        $ready = [];
        $now = $this->transport->now();
        foreach ($messages as $index => $message) {
            try {
                if (!is_array($message)) {
                    throw Compose::refused('Each message is an array of its fields.');
                }
                $ready[] = ['index' => $index, 'message' => Compose::submission($message, $now)];
            } catch (MailsetException $error) {
                $results[$index] = new NotSent(null, $error);
            }
        }
        self::keysOnce($messages, $ready);
        $taken = false;
        foreach (self::chunks($ready) as $chunk) {
            try {
                $answers = $this->submit(array_column($chunk, 'message'));
                foreach ($chunk as $at => $item) {
                    $results[$item['index']] = $answers[$at];
                }
                $taken = true;
            } catch (MailsetException $error) {
                // Once Mailset has taken some, the answer must say which: a later failure lands on each message.
                if (!$taken && in_array($error->errorCode, Transport::CALL_FAILURES, true)) {
                    throw $error;
                }
                foreach ($chunk as $item) {
                    $results[$item['index']] = new NotSent($item['message']['messageId'], $error);
                }
            }
        }
        ksort($results);

        return array_values($results);
    }

    /**
     * Any command by its id, with its input as Mailset takes it: for one this
     * SDK has no method for yet. Answers its `data`, decoded as arrays.
     *
     * @param array<array-key, mixed>|object $input
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     * @throws MailsetException
     */
    public function request(string $command, array|object $input = [], array $options = []): mixed
    {
        return $this->transport->call($command, $input, $options);
    }

    /**
     * One `messages.submitMany` call: one result per message, in order.
     *
     * @param list<array{messageId: string, bytes: int, body: array<string, mixed>}> $messages
     * @return list<Sent|NotSent>
     */
    private function submit(array $messages): array
    {
        $data = $this->transport->call('messages.submitMany', [
            'messages' => array_column($messages, 'body'),
        ]);
        $answers = is_array($data) ? ($data['results'] ?? null) : null;
        if (!is_array($answers) || !array_is_list($answers) || count($answers) !== count($messages)) {
            throw Transport::unreachable(command: 'messages.submitMany');
        }

        return array_map(
            static fn (mixed $answer, array $message): Sent|NotSent => self::resultOf($answer, $message['messageId']),
            $answers,
            $messages,
        );
    }

    /** One message's answer in a `messages.submitMany` reply. */
    private static function resultOf(mixed $value, string $messageId): Sent|NotSent
    {
        if (!is_array($value)) {
            throw Transport::unreachable(command: 'messages.submitMany');
        }
        if (($value['ok'] ?? null) === false) {
            return new NotSent(
                $messageId,
                Transport::errorOf($value['error'] ?? null) ?? Transport::unreachable(command: 'messages.submitMany'),
            );
        }
        $state = $value['state'] ?? null;
        $sendAt = $value['sendAt'] ?? null;
        if (
            ($value['ok'] ?? null) !== true
            || !is_string($value['id'] ?? null)
            || !(is_int($sendAt) || is_float($sendAt))
            || ($state !== 'sent' && $state !== 'queued')
        ) {
            throw Transport::unreachable(command: 'messages.submitMany');
        }
        $skipped = [];
        foreach (is_array($value['skipped'] ?? null) ? $value['skipped'] : [] as $one) {
            // A reason this version doesn't know still counts.
            if (is_array($one) && is_string($one['address'] ?? null) && is_string($one['reason'] ?? null)) {
                $skipped[] = new Skipped($one['address'], $one['reason']);
            }
        }
        $queued = $state === 'queued';

        return new Sent(
            id: $value['id'],
            messageId: $messageId,
            status: $state,
            sendsAt: $queued ? (int) $sendAt : null,
            reason: $queued && is_string($value['held'] ?? null) ? $value['held'] : null,
            skipped: $skipped,
        );
    }

    /**
     * A key names one send, so a batch that carries one twice from the same
     * address is wrong as a whole: the second could only be dropped in
     * silence. It throws before any call, and nothing goes.
     *
     * @param array<array-key, mixed> $messages
     * @param list<array{index: int, message: array{messageId: string, bytes: int, body: array<string, mixed>}}> $ready
     */
    private static function keysOnce(array $messages, array $ready): void
    {
        $seen = [];
        foreach ($ready as $item) {
            $message = $messages[$item['index']];
            if (!is_array($message) || !isset($message['idempotencyKey'])) {
                continue;
            }
            $seen[$item['message']['messageId']][] = $item['index'];
        }
        foreach ($seen as $indexes) {
            if (count($indexes) < 2) {
                continue;
            }
            $first = $messages[$indexes[0]];
            $key = is_array($first) && is_string($first['idempotencyKey'] ?? null) ? $first['idempotencyKey'] : '';
            $last = array_pop($indexes);
            throw Compose::refused(sprintf(
                'idempotencyKey %s is on more than one message of this batch: items %s and %d, counted from 0. A key names one send, so give each message its own. Nothing was sent.',
                json_encode($key, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                implode(', ', $indexes),
                $last,
            ));
        }
    }

    /**
     * Calls of at most 100 messages and 48 MB, in order.
     *
     * @template T of array{index: int, message: array{messageId: string, bytes: int, body: array<string, mixed>}}
     * @param list<T> $items
     * @return list<list<T>>
     */
    private static function chunks(array $items): array
    {
        $chunks = [];
        $current = [];
        $bytes = 0;
        foreach ($items as $item) {
            if (
                count($current) === Compose::MAX_SUBMIT_MESSAGES
                || ($current !== [] && $bytes + $item['message']['bytes'] > Compose::MAX_SUBMIT_BYTES)
            ) {
                $chunks[] = $current;
                $current = [];
                $bytes = 0;
            }
            $current[] = $item;
            $bytes += $item['message']['bytes'];
        }
        if ($current !== []) {
            $chunks[] = $current;
        }

        return $chunks;
    }

    /**
     * The credential the options name, or the environment's.
     *
     * @param array<string, mixed> $options
     */
    private static function credentialFrom(#[\SensitiveParameter] array $options): Credential
    {
        $text = self::nonEmpty($options['key'] ?? null)
            ?? self::nonEmpty($options['token'] ?? null)
            ?? self::env('MAILSET_KEY')
            ?? self::env('MAILSET_TOKEN');
        if ($text === null) {
            throw new InvalidRequestException(
                'invalid_input',
                'No credential: set MAILSET_KEY (an app key: npx @mailset/cli keys create --send --mailbox <address>) or MAILSET_TOKEN (an API token: npx @mailset/cli tokens create "<name>"), or pass key or token.',
            );
        }

        return Credential::parse($text) ?? throw new InvalidRequestException(
            'invalid_input',
            Credential::looksLikeToken($text)
                ? 'That isn’t a MAILSET_TOKEN. Make one with: npx @mailset/cli tokens create "<name>"'
                : 'That isn’t a MAILSET_KEY. Make one with: npx @mailset/cli keys create --send --mailbox <address>',
        );
    }

    /** A variable of the environment, wherever this app's framework put it. */
    private static function env(string $name): ?string
    {
        return self::nonEmpty($_SERVER[$name] ?? null)
            ?? self::nonEmpty($_ENV[$name] ?? null)
            ?? self::nonEmpty(getenv($name));
    }

    private static function nonEmpty(mixed $value): ?string
    {
        return is_string($value) && trim($value) !== '' ? $value : null;
    }

    /**
     * `Mailset-Client`: this SDK, its version, and the framework, PHP and OS
     * it runs on, so Mailset knows which SDKs are in use. Nothing personal:
     * no host, path, user or app name.
     */
    public static function clientHeader(): string
    {
        $parts = [];
        $framework = self::framework();
        if ($framework !== null) {
            $parts[] = $framework;
        }
        $parts[] = 'php ' . PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION . '.' . PHP_RELEASE_VERSION;
        $parts[] = strtolower(PHP_OS_FAMILY);
        $clean = array_map(static fn (string $part): string => preg_replace('/[^\x20-\x7e]|[();]/', '', $part) ?? '', $parts);

        return 'php/' . self::VERSION . ' (' . implode('; ', $clean) . ')';
    }

    /** Laravel or Symfony, when the app already loaded it: never autoloads anything to find out. */
    private static function framework(): ?string
    {
        foreach ([
            'laravel' => 'Illuminate\Foundation\Application',
            'symfony' => 'Symfony\Component\HttpKernel\Kernel',
        ] as $name => $class) {
            // Neither is a dependency: found only when the app already loaded it.
            // @phpstan-ignore function.impossibleType
            if (class_exists($class, false) && defined("{$class}::VERSION")) {
                $version = constant("{$class}::VERSION");

                return is_string($version) ? "{$name} {$version}" : $name;
            }
        }

        return null;
    }

    /** Which credential it holds, never any of it. */
    public function __toString(): string
    {
        return 'Mailset\Client(' . $this->credentialName() . ')';
    }

    /** @return array<string, string> */
    public function __debugInfo(): array
    {
        return ['credential' => $this->credentialName(), 'baseUrl' => $this->transport->baseUrl];
    }

    /** @return array<string, mixed> */
    public function __serialize(): array
    {
        throw new \LogicException("A Mailset client can't be serialized: make a new one where it's needed.");
    }

    private function credentialName(): string
    {
        return $this->transport->credential->kind === Credential::KEY ? 'MAILSET_KEY' : 'MAILSET_TOKEN';
    }
}
