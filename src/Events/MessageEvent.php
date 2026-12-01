<?php

declare(strict_types=1);

namespace Mailset\Events;

use Mailset\Internal\Wire;

/** What every event about one message carries. Never a subject or anything from the body. */
abstract class MessageEvent extends MailEvent
{
    /** Mailset's id for the message: the `id` that `send` answered. */
    public readonly string $message;

    /** Its Message-ID header, without the angle brackets: `messageId` from `send`. */
    public readonly string $messageId;

    /** One recipient: a message to three people has three of each event. */
    public readonly string $recipient;

    /** The app key that sent it, by the name it was approved with. */
    public readonly string $app;

    /**
     * Present when the same content went to this recipient from the same
     * address less than 10 minutes before, under another Message-ID: the
     * `message` of that earlier send. Both were sent. It most often means a
     * retry without an `idempotencyKey`: give the send one and the second
     * never goes.
     */
    public readonly ?string $duplicateOf;

    /** @param array<string, mixed> $raw */
    public function __construct(array $raw, ?\stdClass $wire = null)
    {
        $this->message = Wire::string($raw['message'] ?? null);
        $this->messageId = Wire::string($raw['messageId'] ?? null);
        $this->recipient = Wire::string($raw['recipient'] ?? null);
        $this->app = Wire::string($raw['app'] ?? null);
        $this->duplicateOf = isset($raw['duplicateOf']) ? Wire::string($raw['duplicateOf']) : null;
        parent::__construct($raw, $wire);
    }
}
