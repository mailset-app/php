<?php

declare(strict_types=1);

namespace Mailset\Events;

use Mailset\Internal\Wire;

/** Mailset couldn’t send it: the provider refused it, its app was paused, or five tries failed. */
final class FailedEvent extends MessageEvent
{
    /** Why, in words for people. */
    public readonly string $reason;

    /** @param array<string, mixed> $raw */
    public function __construct(array $raw, ?\stdClass $wire = null)
    {
        $this->reason = Wire::string($raw['reason'] ?? null);
        parent::__construct($raw, $wire);
    }
}
