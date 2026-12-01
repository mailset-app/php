<?php

declare(strict_types=1);

namespace Mailset\Internal;

use Mailset\Approval;
use Mailset\Approvals;
use Mailset\Exception\ConnectionException;
use Mailset\Exception\InvalidRequestException;
use Mailset\Exception\PermissionException;
use Mailset\Exception\TimeoutException;
use Mailset\Issue;
use Mailset\MailsetException;
use Mailset\PasskeyPurpose;

/**
 * @internal How a client reaches Mailset: each command refused at home when
 * the credential can't run it, else signed and sent as `POST /v1/<id>`,
 * tried again after a network failure or a 5xx, and its answer read.
 */
final class Transport
{
    /** The longest `Retry-After` a client waits, in seconds. */
    private const MAX_RETRY_AFTER = 20.0;

    /** The options a call takes beside its input. */
    private const CALL_OPTIONS = ['org', 'approval', 'timeout'];

    /** A whole call that failed this way says nothing about any one message: the key or the network. */
    public const CALL_FAILURES = ['unauthorized', 'forbidden', 'unavailable', 'internal'];

    /** What `mailset keys create` asks for each grant. */
    private const GRANT_FLAGS = [
        'read' => '--read --mailbox <address>',
        'send' => '--send --mailbox <address>',
        'campaigns' => '--campaigns',
    ];

    /** Whether this process already said this SDK is out of date. */
    private static bool $warned = false;

    /**
     * @param \Closure(array{method: string, url: string, headers: array<string, string>, body: string, timeout: float}): array{status: int, headers: array<string, string>, body: string} $http
     * @param \Closure(): int $clock
     * @param \Closure(float): void $sleep
     * @param (\Closure(Approval): void)|null $onApproval
     */
    public function __construct(
        public readonly Credential $credential,
        public readonly string $baseUrl,
        private readonly float $timeout,
        private readonly int $maxRetries,
        private readonly ?string $org,
        private readonly ?\Closure $onApproval,
        private readonly \Closure $http,
        private readonly \Closure $clock,
        private readonly \Closure $sleep,
        private readonly string $client,
    ) {
    }

    /** The client's clock, in ms since the epoch. */
    public function now(): int
    {
        return ($this->clock)();
    }

    /**
     * One command: refused here when this credential can't run it, else
     * signed and sent. Answers its `data`, decoded as arrays.
     *
     * @param array<array-key, mixed>|object $input
     * @param array<string, mixed> $options
     */
    public function call(string $id, array|object $input, array $options = []): mixed
    {
        foreach (array_keys($options) as $name) {
            if (!in_array($name, self::CALL_OPTIONS, true)) {
                throw new \InvalidArgumentException(sprintf(
                    '%s isn’t an option of a call. A call takes %s.',
                    var_export($name, true),
                    implode(', ', self::CALL_OPTIONS),
                ));
            }
        }
        $info = CommandTable::COMMANDS[$id] ?? null;
        $wrong = $this->mismatch($id, $info);
        if ($wrong !== null) {
            throw $wrong;
        }
        $org = $options['org'] ?? $this->org;
        $approval = $options['approval'] ?? null;
        $body = ['input' => $input === [] ? new \stdClass() : $input];
        if (is_string($org) && $org !== '') {
            $body['org'] = $org;
        }
        if (is_string($approval) && $approval !== '') {
            $body['approval'] = $approval;
        }
        try {
            return $this->raw('POST', CommandTable::PATH . $id, $body, $options, $id);
        } catch (MailsetException $error) {
            if (
                $error->errorCode === 'step_up_required'
                && $error->purpose !== null
                && $this->onApproval !== null
                && !is_string($approval)
            ) {
                $approvals = new Approvals($this);
                $opened = $approvals->request($error->purpose);
                ($this->onApproval)($opened);

                return $this->call($id, $input, ['approval' => $approvals->wait($opened)] + $options);
            }
            throw $this->grantRefusal($error, $id, $info);
        }
    }

    /**
     * One request, signed, tried again after a network failure, a try that
     * timed out, or a 5xx. The body is encoded once: every try sends the same
     * bytes, signed again, so a send keeps its Message-ID. `$body` null sends
     * none (a GET).
     *
     * @param array<string, mixed> $options
     */
    public function raw(string $method, string $path, mixed $body, array $options = [], ?string $command = null): mixed
    {
        try {
            $bytes = $body === null ? '' : Wire::json($body);
        } catch (\JsonException $error) {
            throw MailsetException::of(
                'invalid_input',
                'That input can’t be written as JSON: ' . $error->getMessage() . '.',
                command: $command,
            );
        }
        $timeout = $options['timeout'] ?? $this->timeout;
        $timeout = is_int($timeout) || is_float($timeout) ? (float) $timeout : $this->timeout;
        for ($try = 0; ; $try++) {
            $headers = [
                'Authorization' => 'Bearer ' . $this->credential->token(),
                'Mailset-Client' => $this->client,
            ] + $this->proof($method, $path, $bytes);
            if ($method === 'POST') {
                $headers['Content-Type'] = 'application/json';
            }
            try {
                $response = ($this->http)([
                    'method' => $method,
                    'url' => $this->baseUrl . $path,
                    'headers' => $headers,
                    'body' => $bytes,
                    'timeout' => $timeout,
                ]);
            } catch (\Exception $error) {
                if ($try >= $this->maxRetries) {
                    throw $error instanceof TimeoutException
                        ? self::timedOut($timeout, $command, $error)
                        : self::unreachable(null, $command, $error);
                }
                ($this->sleep)(self::pause($try, null));
                continue;
            }
            $answered = array_change_key_case($response['headers']);
            $this->notice($answered['mailset-notice'] ?? null);
            if ($response['status'] >= 500 && $try < $this->maxRetries) {
                ($this->sleep)(self::pause($try, $answered['retry-after'] ?? null));
                continue;
            }

            return self::reply($response['status'], $response['body'], $command);
        }
    }

    /**
     * The headers that prove this credential made this request now:
     * `ms-time`, and `ms-proof` over the method, path, time and body digest.
     *
     * @return array{ms-time: string, ms-proof: string}
     */
    public function proof(string $method, string $path, string $body): array
    {
        $time = (string) $this->now();
        $digest = Wire::base64url(hash('sha256', $body, true));
        $message = "ms-proof-v1\n" . strtoupper($method) . "\n{$path}\n{$time}\n{$digest}";

        return ['ms-time' => $time, 'ms-proof' => Wire::base64url($this->credential->sign($message))];
    }

    /** How long to wait before try `$try + 1`, in seconds: what `Retry-After` asks, or a doubling pause with jitter. */
    public static function pause(int $try, ?string $retryAfter): float
    {
        if ($retryAfter !== null && is_numeric(trim($retryAfter)) && (float) $retryAfter >= 0) {
            return min((float) $retryAfter, self::MAX_RETRY_AFTER);
        }
        $jitter = 0.5 + mt_rand() / mt_getrandmax() / 2;

        return min(8.0, 0.5 * 2 ** $try) * $jitter;
    }

    /** `Mailset-Notice: upgrade`: this version is old. Said once per process, on stderr. */
    private function notice(?string $notice): void
    {
        if (self::$warned || $notice === null || stripos($notice, 'upgrade') === false) {
            return;
        }
        self::$warned = true;
        $line = 'Mailset: this version of the mailset-app/php package is out of date. Upgrade it: composer require mailset-app/php';
        if (PHP_SAPI === 'cli' && defined('STDERR')) {
            fwrite(STDERR, $line . PHP_EOL);
        } else {
            error_log($line);
        }
    }

    /** Mailset's answer: its data, or its refusal thrown. */
    private static function reply(int $status, string $body, ?string $command): mixed
    {
        try {
            $reply = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            throw self::unreachable($status, $command);
        }
        if (is_array($reply) && ($reply['ok'] ?? null) === true) {
            return $reply['data'] ?? null;
        }
        $error = is_array($reply) ? self::errorOf($reply['error'] ?? null, $status, $command) : null;

        throw $error ?? self::unreachable($status, $command);
    }

    /** A refusal as Mailset words it, or null when it isn't one. */
    public static function errorOf(mixed $error, ?int $status = null, ?string $command = null): ?MailsetException
    {
        if (!is_array($error) || !is_string($error['code'] ?? null) || !is_string($error['message'] ?? null)) {
            return null;
        }
        $retryAt = $error['retryAt'] ?? null;

        return MailsetException::of(
            $error['code'],
            $error['message'],
            refusal: is_string($error['refusal'] ?? null) ? $error['refusal'] : null,
            retryAt: is_int($retryAt) || is_float($retryAt) ? (int) $retryAt : null,
            status: $status,
            issues: self::issuesOf($error['issues'] ?? null),
            purpose: self::purposeOf($error['purpose'] ?? null),
            command: $command,
        );
    }

    /** @return list<Issue> */
    private static function issuesOf(mixed $issues): array
    {
        if (!is_array($issues)) {
            return [];
        }
        $out = [];
        foreach ($issues as $issue) {
            if (!is_array($issue) || !is_array($issue['path'] ?? null) || !is_string($issue['message'] ?? null)) {
                continue;
            }
            $path = array_values(array_filter($issue['path'], static fn (mixed $part): bool => is_string($part) || is_int($part)));
            $out[] = new Issue($path, $issue['message']);
        }

        return $out;
    }

    public static function purposeOf(mixed $purpose): ?PasskeyPurpose
    {
        if (!is_array($purpose) || !is_string($purpose['kind'] ?? null) || !is_string($purpose['id'] ?? null)) {
            return null;
        }

        return new PasskeyPurpose($purpose['kind'], $purpose['id'], is_string($purpose['org'] ?? null) ? $purpose['org'] : null);
    }

    /** The last try ran out of its timeout: unavailable, as a network failure, and saying so. */
    private static function timedOut(float $seconds, ?string $command, \Throwable $previous): TimeoutException
    {
        $shown = rtrim(rtrim(sprintf('%.3f', $seconds), '0'), '.');

        return new TimeoutException('unavailable', "Mailset didn’t answer within {$shown} s.", command: $command, previous: $previous);
    }

    /** Mailset out of reach, or an answer that isn't Mailset's. */
    public static function unreachable(?int $status = null, ?string $command = null, ?\Throwable $previous = null): ConnectionException
    {
        return new ConnectionException('unavailable', 'The Mailset API can’t be reached.', status: $status, command: $command, previous: $previous);
    }

    /**
     * A command this credential can't run, refused before anything is sent.
     *
     * @param array{0: string|null, 1: list<string>, 2: bool}|null $info
     */
    private function mismatch(string $id, ?array $info): ?PermissionException
    {
        if ($info === null || in_array($this->credential->kind, $info[1], true)) {
            return null;
        }
        if ($this->credential->kind === Credential::KEY) {
            return new PermissionException(
                'forbidden',
                "{$id} needs an API token (MAILSET_TOKEN): an app key (MAILSET_KEY) can’t run it. Make a token with: npx @mailset/cli tokens create \"<name>\"",
                command: $id,
                needs: 'MAILSET_TOKEN',
            );
        }

        return new PermissionException(
            'forbidden',
            "{$id} answers only for an app key (MAILSET_KEY), and this is an API token. Make a key with: npx @mailset/cli keys create --send --mailbox <address>",
            command: $id,
            needs: 'MAILSET_KEY',
        );
    }

    /**
     * Mailset's "the grant doesn't allow that", said with the grant this command needs.
     *
     * @param array{0: string|null, 1: list<string>, 2: bool}|null $info
     */
    private function grantRefusal(MailsetException $error, string $id, ?array $info): MailsetException
    {
        $grant = $info[0] ?? null;
        $flags = $grant === null ? null : (self::GRANT_FLAGS[$grant] ?? null);
        if (
            $error->errorCode !== 'forbidden'
            || $this->credential->kind !== Credential::KEY
            || $flags === null
            || stripos($error->getMessage(), 'grant') === false
        ) {
            return $error;
        }

        return new PermissionException(
            'forbidden',
            "{$id} needs a key with the {$grant} grant, or an API token (MAILSET_TOKEN). Make one with: npx @mailset/cli keys create {$flags}",
            status: $error->status,
            command: $id,
            needs: "MAILSET_KEY with the {$grant} grant",
            previous: $error,
        );
    }

    /** Refuses text no message may carry before it leaves: what can't be JSON. */
    public static function refused(string $message): InvalidRequestException
    {
        return new InvalidRequestException('invalid_input', $message);
    }

    /** @return array<string, string> */
    public function __debugInfo(): array
    {
        return [
            'credential' => $this->credential->kind === Credential::KEY ? 'MAILSET_KEY' : 'MAILSET_TOKEN',
            'baseUrl' => $this->baseUrl,
        ];
    }

    /** @return array<string, mixed> */
    public function __serialize(): array
    {
        throw new \LogicException("A Mailset client can't be serialized: make a new one where it's needed.");
    }
}
