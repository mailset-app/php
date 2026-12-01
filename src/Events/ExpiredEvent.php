<?php

declare(strict_types=1);

namespace Mailset\Events;

use Mailset\Internal\Wire;

/** Its `deliverBy` came while it waited, so it never went. */
final class ExpiredEvent extends MessageEvent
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
