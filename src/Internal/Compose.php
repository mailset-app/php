<?php

declare(strict_types=1);

namespace Mailset\Internal;

use Mailset\Exception\InvalidRequestException;
use Mailset\Exception\RateLimitException;

/**
 * @internal A message's fields as `send`, `campaigns->submit` and
 * `sending->submit` take them, checked and built into the whole message.
 * Anything a header can't carry is refused here, before any call.
 */
final class Compose
{
    /** The whole message, files included, that Mailset takes. */
    public const MAX_MESSAGE_BYTES = 20 * 1024 * 1024;

    /** The most messages one `messages.submitMany` takes. */
    public const MAX_SUBMIT_MESSAGES = 100;

    /** The messages of one `messages.submitMany`, all together, before base64. */
    public const MAX_SUBMIT_BYTES = 48 * 1024 * 1024;

    /** The longest `idempotencyKey`, in characters. */
    public const MAX_IDEMPOTENCY_KEY = 255;

    /** A message's own fields. */
    public const MESSAGE_FIELDS = ['from', 'to', 'cc', 'bcc', 'replyTo', 'subject', 'text', 'html', 'attachments', 'headers'];

    /** What `send` takes beside them. */
    public const SEND_FIELDS = [...self::MESSAGE_FIELDS, 'mode', 'keepCopy', 'deliverBy', 'idempotencyKey'];

    /** Headers Mailset writes itself. Setting one would let a caller pose as someone. */
    private const RESERVED = [
        'from', 'sender', 'to', 'cc', 'bcc', 'reply-to', 'subject', 'date',
        'message-id', 'mime-version', 'content-type', 'content-transfer-encoding', 'return-path',
    ];

    private const UNITS = ['s' => 1000, 'm' => 60_000, 'h' => 3_600_000, 'd' => 86_400_000];

    /**
     * The whole message and its Message-ID: random, or the one an
     * `idempotencyKey` stands for.
     *
     * @param array<array-key, mixed> $fields
     * @param list<string> $allowed
     * @return array{raw: string, messageId: string}
     */
    public static function message(array $fields, int $now, array $allowed = self::SEND_FIELDS): array
    {
        self::only($fields, $allowed);
        foreach (['from', 'to', 'subject', 'text'] as $needed) {
            if (!array_key_exists($needed, $fields)) {
                throw self::refused("A message needs from, to, subject and text, and this one has no {$needed}.");
            }
        }
        $from = self::address($fields['from'], 'from');
        $domain = explode('@', $from['email'])[1] ?? 'mailset.app';
        $messageId = isset($fields['idempotencyKey'])
            ? self::idempotentId($fields['idempotencyKey'], $from['email'])
            : bin2hex(random_bytes(16)) . "@{$domain}";
        $html = $fields['html'] ?? null;
        $raw = Mime::message([
            'from' => Mime::address($from['name'], $from['email'], 6),
            'to' => self::shown($fields['to'] ?? null, 'to'),
            'cc' => self::shown($fields['cc'] ?? null, 'cc'),
            'subject' => self::text($fields['subject'], 'The subject', true),
            'text' => self::text($fields['text'], 'The text', false),
            'html' => $html === null ? null : self::text($html, 'The HTML', false),
            'files' => self::files($fields['attachments'] ?? null),
            'date' => $now,
            'messageId' => $messageId,
            'extraHeaders' => self::extraHeaders($fields),
        ], 'ms_' . bin2hex(random_bytes(12)));

        return ['raw' => $raw, 'messageId' => $messageId];
    }

    /**
     * One message, ready for `messages.submitMany`: refused here when it
     * can't be sent as given.
     *
     * @param array<array-key, mixed> $fields
     * @return array{messageId: string, bytes: int, body: array<string, mixed>}
     */
    public static function submission(array $fields, int $now): array
    {
        $message = self::message($fields, $now);
        $bytes = strlen($message['raw']);
        if ($bytes > self::MAX_MESSAGE_BYTES) {
            throw new RateLimitException('limit_reached', 'That message is larger than 20 MB.');
        }
        $keepCopy = $fields['keepCopy'] ?? false;
        if (!is_bool($keepCopy)) {
            throw self::refused('keepCopy is true or false.');
        }
        $body = ['data' => base64_encode($message['raw']), 'transactional' => !$keepCopy];
        $mode = $fields['mode'] ?? null;
        if ($mode !== null && $mode !== '') {
            if (!is_string($mode)) {
                throw self::refused('mode is transactional or promotional.');
            }
            $body['mode'] = $mode;
        }
        $deliverBy = self::deadline($fields['deliverBy'] ?? null, $now);
        if ($deliverBy !== null) {
            $body['deliverBy'] = $deliverBy;
        }

        return ['messageId' => $message['messageId'], 'bytes' => $bytes, 'body' => $body];
    }

    /**
     * The Message-ID an `idempotencyKey` stands for: a hash of the key and
     * the From address, at the From domain. Mailset answers the first receipt
     * when a mailbox submits a Message-ID it already took, so the same key
     * from the same address is the same send.
     */
    public static function idempotentId(mixed $key, string $email): string
    {
        if (!is_string($key) || trim($key) === '') {
            throw self::refused('idempotencyKey can’t be empty.');
        }
        if (self::length($key) > self::MAX_IDEMPOTENCY_KEY) {
            throw self::refused('idempotencyKey is at most ' . self::MAX_IDEMPOTENCY_KEY . ' characters.');
        }
        self::noBreaks($key, 'idempotencyKey');
        $email = self::lower($email);
        $hash = hash('sha256', "mailset-idempotency-v1\n{$email}\n{$key}");

        return substr($hash, 0, 32) . '@' . (explode('@', $email)[1] ?? 'mailset.app');
    }

    /** `deliverBy` as Mailset takes it: ms since the epoch. */
    public static function deadline(mixed $value, int $now): ?int
    {
        if ($value === null) {
            return null;
        }
        if ($value instanceof \DateTimeInterface) {
            return (int) $value->format('Uv');
        }
        if (is_string($value) && preg_match('/^\s*(\d+)\s*([smhd])\s*$/', $value, $match) === 1) {
            return $now + (int) $match[1] * self::UNITS[$match[2]];
        }
        throw self::refused('deliverBy takes a DateTimeInterface, or a time from now like 30s, 10m or 2h.');
    }

    /**
     * Refuses a field this call doesn't take, so a typo (`reply_to`) isn't
     * dropped in silence.
     *
     * @param array<array-key, mixed> $fields
     * @param list<string> $allowed
     */
    public static function only(array $fields, array $allowed): void
    {
        foreach (array_keys($fields) as $name) {
            if (!in_array($name, $allowed, true)) {
                throw self::refused(sprintf('%s isn’t a field this takes. It takes %s.', var_export($name, true), implode(', ', $allowed)));
            }
        }
    }

    /**
     * An address: `ana@example.com`, `Ana <ana@example.com>`, or `['name' => …, 'email' => …]`.
     *
     * @return array{name: string|null, email: string}
     */
    public static function address(mixed $address, string $what): array
    {
        if (is_array($address) && array_key_exists('email', $address)) {
            $name = $address['name'] ?? null;
            if ($name !== null && !is_string($name)) {
                throw self::refused("A name in {$what} is text.");
            }

            return [
                'name' => $name === null || $name === '' ? null : self::noBreaks(self::text($name, 'A name', true), 'A name'),
                'email' => trim(self::noBreaks(self::text($address['email'], 'An address', true), 'An address')),
            ];
        }
        if (!is_string($address)) {
            throw self::refused("{$what} takes an address as text, ['name' => …, 'email' => …], or a list of them.");
        }
        $value = trim(self::noBreaks(self::text($address, 'An address', true), 'An address'));
        if (preg_match('/^(.*)<([^<>\s]+@[^<>\s]+)>$/', $value, $named) !== 1) {
            return ['name' => null, 'email' => $value];
        }
        $name = trim($named[1]);
        if (preg_match('/^"(.*)"$/', $name, $quoted) === 1) {
            $name = $quoted[1];
        }

        return ['name' => $name === '' ? null : $name, 'email' => $named[2]];
    }

    /**
     * One address or a list of them, each written out for a header.
     *
     * @return list<string>
     */
    private static function shown(mixed $value, string $what): array
    {
        if ($value === null) {
            return [];
        }
        $list = is_array($value) && array_is_list($value) ? $value : [$value];

        return array_map(static function (mixed $one) use ($what): string {
            $address = self::address($one, $what);

            return Mime::address($address['name'], $address['email']);
        }, $list);
    }

    /**
     * The Bcc, Reply-To and caller's own header lines.
     *
     * @param array<array-key, mixed> $fields
     * @return list<string>
     */
    private static function extraHeaders(array $fields): array
    {
        $lines = [];
        // Mailset reads Bcc to know who gets it, then takes it out of what's sent.
        $bcc = self::shown($fields['bcc'] ?? null, 'bcc');
        if ($bcc !== []) {
            $lines[] = 'Bcc: ' . Mime::addressList($bcc, 5);
        }
        $replyTo = self::shown($fields['replyTo'] ?? null, 'replyTo');
        if ($replyTo !== []) {
            $lines[] = 'Reply-To: ' . Mime::addressList($replyTo, 10);
        }
        $headers = $fields['headers'] ?? [];
        if (!is_array($headers)) {
            throw self::refused('headers takes an array of names and values.');
        }
        foreach ($headers as $name => $value) {
            $name = (string) $name;
            if (preg_match('/^[A-Za-z0-9-]+$/', $name) !== 1 || in_array(strtolower($name), self::RESERVED, true)) {
                throw self::refused("{$name} isn’t a header this can set.");
            }
            if (!is_string($value) && !is_int($value)) {
                throw self::refused("{$name} takes text.");
            }
            $lines[] = "{$name}: " . self::noBreaks(self::text((string) $value, $name, true), $name);
        }

        return $lines;
    }

    /**
     * The files: each a name, a type, and its bytes (`content`) or their `base64`.
     *
     * @return list<array{name: string, contentType: string, bytes: string}>
     */
    private static function files(mixed $attachments): array
    {
        if ($attachments === null) {
            return [];
        }
        if (!is_array($attachments) || !array_is_list($attachments)) {
            throw self::refused('attachments takes a list of files.');
        }
        $files = [];
        foreach ($attachments as $file) {
            if (!is_array($file) || !is_string($file['filename'] ?? null)) {
                throw self::refused('Each attachment needs a filename.');
            }
            $name = $file['filename'];
            self::only($file, ['filename', 'contentType', 'content', 'base64']);
            if (is_string($file['content'] ?? null)) {
                $bytes = $file['content'];
            } elseif (is_string($file['base64'] ?? null)) {
                $bytes = base64_decode(preg_replace('/\s+/', '', $file['base64']) ?? '', true);
                if ($bytes === false) {
                    throw self::refused("{$name} isn’t valid base64.");
                }
            } else {
                throw self::refused("{$name} needs its bytes as content, or as base64.");
            }
            $type = $file['contentType'] ?? 'application/octet-stream';
            if (!is_string($type)) {
                throw self::refused("{$name}’s contentType is text.");
            }
            $files[] = [
                'name' => self::noBreaks(self::text($name, 'A file name', true), 'A file name'),
                'contentType' => self::noBreaks(self::text($type, 'A content type', true), 'A content type'),
                'bytes' => $bytes,
            ];
        }

        return $files;
    }

    /** Text the message carries: a string of valid UTF-8, and in a header one line. */
    private static function text(mixed $value, string $what, bool $header): string
    {
        if (!is_string($value)) {
            throw self::refused("{$what} is text.");
        }
        if (!Mime::isUtf8($value)) {
            throw self::refused("{$what} isn’t valid UTF-8.");
        }

        return $header ? self::noBreaks($value, $what) : $value;
    }

    private static function noBreaks(string $value, string $what): string
    {
        if (strpbrk($value, "\r\n") !== false) {
            throw self::refused("{$what} can’t contain line breaks.");
        }

        return $value;
    }

    /** Characters, not bytes, as the key's limit counts them. */
    private static function length(string $text): int
    {
        $count = preg_match_all('/./us', $text);

        return $count === false ? strlen($text) : $count;
    }

    private static function lower(string $text): string
    {
        return function_exists('mb_strtolower') ? mb_strtolower($text, 'UTF-8') : strtolower($text);
    }

    public static function refused(string $message): InvalidRequestException
    {
        return new InvalidRequestException('invalid_input', $message);
    }
}
