<?php

declare(strict_types=1);

namespace Mailset\Events;

use Mailset\Internal\Wire;

/** A limit holds it, so it goes out later. */
final class QueuedEvent extends MessageEvent
{
    /** When it should go out, in ms since the epoch. */
    public readonly int $sendsAt;

    /** Why it waits, in words for people. */
    public readonly string $reason;

    /** @param array<string, mixed> $raw */
    public function __construct(array $raw, ?\stdClass $wire = null)
    {
        $this->sendsAt = Wire::int($raw['sendsAt'] ?? null);
        $this->reason = Wire::string($raw['reason'] ?? null);
        parent::__construct($raw, $wire);
    }
}
