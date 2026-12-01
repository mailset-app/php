<?php

declare(strict_types=1);

namespace Mailset\Events;

use Mailset\Internal\Wire;

/** It came back. */
final class BouncedEvent extends MessageEvent
{
    /** How: hard or soft, its class, and the receiving server's reply (Mailset's words for `suppressed`). */
    public readonly Bounce $bounce;

    /** @param array<string, mixed> $raw */
    public function __construct(array $raw, ?\stdClass $wire = null)
    {
        $this->bounce = Bounce::fromArray(Wire::object($raw['bounce'] ?? null));
        parent::__construct($raw, $wire);
    }
}
