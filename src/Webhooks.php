<?php

declare(strict_types=1);

namespace Mailset;

use Mailset\Events\MailEvent;
use Mailset\Exception\AuthenticationException;
use Mailset\Exception\InvalidRequestException;

/**
 * Checks that a request came from Mailset, and hands you its events. It
 * needs no client: a service that only receives events holds no
 * `MAILSET_KEY`, only the hook's secret. `$mailset->webhooks` is this too.
 *
 * ```php
 * $events = Mailset\Webhooks::verify(file_get_contents('php://input'), getallheaders(), $secret);
 * ```
 */
final class Webhooks
{
    /** How old a signature may be, in seconds, unless told. */
    public const TOLERANCE = 300;

    /**
     * The events in a request from your hook, once its `Mailset-Signature`
     * proves Mailset sent it with your secret in the last 5 minutes. Answer
     * 2xx once you've kept them: Mailset sends a batch again, the same ids,
     * until you do.
     *
     * @param string $body The body exactly as it arrived, before any JSON
     *   parsing: the signature covers these bytes. `file_get_contents('php://input')`,
     *   or `$request->getContent()` in Laravel and Symfony.
     * @param array<array-key, mixed>|object|string|null $headers The request's
     *   headers: `getallheaders()`, `$_SERVER`, Laravel's or Symfony's
     *   `$request->headers`, a PSR-7 request, or the `Mailset-Signature`
     *   value itself.
     * @param string $secret The hook's signing secret, from `mailset hooks set`.
     * @param int $tolerance How old a signature may be, in seconds.
     * @param \DateTimeInterface|int|null $now The clock, in ms since the epoch. Only tests set it.
     * @return list<MailEvent>
     * @throws AuthenticationException `unauthorized`, for a missing or wrong signature.
     * @throws MailsetException `expired`, for a signature older (or newer) than the tolerance.
     * @throws InvalidRequestException `invalid_input`, for a body that isn't events.
     */
    public static function verify(
        string $body,
        array|object|string|null $headers,
        #[\SensitiveParameter] string $secret,
        int $tolerance = self::TOLERANCE,
        \DateTimeInterface|int|null $now = null,
    ): array {
        $header = trim(self::signatureOf($headers) ?? '');
        if (preg_match('/^t=(\d+),v1=([0-9a-f]{64})$/D', $header, $signed) !== 1) {
            throw new AuthenticationException('unauthorized', 'This request carries no Mailset-Signature.');
        }
        $ours = hash_hmac('sha256', "{$signed[1]}.{$body}", $secret);
        if (!hash_equals($ours, $signed[2])) {
            throw new AuthenticationException('unauthorized', 'The Mailset-Signature doesn’t match. Check the hook’s secret.');
        }
        $nowMs = match (true) {
            $now instanceof \DateTimeInterface => (int) $now->format('Uv'),
            is_int($now) => $now,
            default => (int) floor(microtime(true) * 1000),
        };
        if (abs($nowMs / 1000 - (int) $signed[1]) > $tolerance) {
            throw new MailsetException('expired', 'The Mailset-Signature is too old.');
        }
        $notEvents = new InvalidRequestException('invalid_input', 'That body isn’t a batch of Mailset events.');
        try {
            $raw = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
            $wire = json_decode($body, false, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            throw $notEvents;
        }
        if (
            !is_array($raw)
            || !is_array($raw['events'] ?? null)
            || !array_is_list($raw['events'])
            || !$wire instanceof \stdClass
            || !is_array($wire->events ?? null)
        ) {
            throw $notEvents;
        }
        $events = [];
        foreach ($raw['events'] as $index => $event) {
            $kept = $wire->events[$index] ?? null;
            if (
                !is_array($event)
                || !is_string($event['id'] ?? null)
                || !is_string($event['type'] ?? null)
                || !(is_int($event['at'] ?? null) || is_float($event['at'] ?? null))
                || !$kept instanceof \stdClass
            ) {
                throw $notEvents;
            }
            /** @var array<string, mixed> $event */
            $events[] = MailEvent::fromArray($event, $kept);
        }

        return $events;
    }

    /**
     * `Mailset-Signature`, in whichever shape this server hands headers.
     *
     * @param array<array-key, mixed>|object|string|null $headers
     */
    private static function signatureOf(array|object|string|null $headers): ?string
    {
        if ($headers === null || is_string($headers)) {
            return $headers;
        }
        if (is_object($headers)) {
            // A PSR-7 message, or Symfony's (and so Laravel's) HeaderBag.
            if (method_exists($headers, 'getHeaderLine')) {
                $line = $headers->getHeaderLine('Mailset-Signature');

                return is_string($line) && $line !== '' ? $line : null;
            }
            if (method_exists($headers, 'get')) {
                $value = $headers->get('mailset-signature');

                return is_string($value) ? $value : null;
            }
            $headers = get_object_vars($headers);
        }
        foreach ($headers as $name => $value) {
            $name = strtolower(str_replace('_', '-', (string) $name));
            if ($name !== 'mailset-signature' && $name !== 'http-mailset-signature') {
                continue;
            }
            if (is_array($value)) {
                $value = reset($value);
            }

            return is_string($value) ? $value : null;
        }

        return null;
    }
}
