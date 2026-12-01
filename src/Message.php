<?php

declare(strict_types=1);

namespace Mailset;

use Mailset\Internal\Compose;

/**
 * A whole RFC 5322 message, built from its fields exactly as `send` builds
 * it: for a call this SDK doesn't wrap, or to look at what goes out.
 * `base64_encode($message->raw)` is the `data` that `messages.submit` takes.
 */
final class Message
{
    private function __construct(
        /** The message, headers and body, with CRLF line ends. */
        public readonly string $raw,
        /** Its Message-ID, without the angle brackets. */
        public readonly string $messageId,
    ) {
    }

    /**
     * Builds the message. It takes the same fields as `Client::send`; `mode`,
     * `keepCopy` and `deliverBy` are the send's, so they change nothing here.
     * With an `idempotencyKey`, the Message-ID is the one that key stands for.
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
     * } $fields
     * @param \DateTimeInterface|null $date Its Date header: now unless given.
     * @throws Exception\InvalidRequestException When a field can't go in a message.
     */
    public static function build(array $fields, ?\DateTimeInterface $date = null): self
    {
        $now = $date === null ? (int) floor(microtime(true) * 1000) : (int) $date->format('Uv');
        $message = Compose::message($fields, $now);

        return new self($message['raw'], $message['messageId']);
    }
}
