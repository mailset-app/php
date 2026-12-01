<?php

declare(strict_types=1);

namespace Mailset\Events;

use Mailset\Internal\Wire;

/**
 * Someone used Mailset's unsubscribe link in promotional mail this app sent.
 * From now on promotional mail from that mailbox to them is skipped, so take
 * them off your own list too. Transactional mail still reaches them.
 */
final class UnsubscribedEvent extends MailEvent
{
    /** The address that unsubscribed, in lowercase. */
    public readonly string $recipient;

    /** The app key whose mail the link was in, by the name it was approved with. */
    public readonly ?string $app;

    /** Mailset's id for the message the link was in: the `id` that `send` answered. */
    public readonly ?string $message;

    /** That message's Message-ID header, without the angle brackets. */
    public readonly ?string $messageId;

    /** @param array<string, mixed> $raw */
    public function __construct(array $raw, ?\stdClass $wire = null)
    {
        $this->recipient = Wire::string($raw['recipient'] ?? null);
        $this->app = isset($raw['app']) ? Wire::string($raw['app']) : null;
        $this->message = isset($raw['message']) ? Wire::string($raw['message']) : null;
        $this->messageId = isset($raw['messageId']) ? Wire::string($raw['messageId']) : null;
        parent::__construct($raw, $wire);
    }
}
