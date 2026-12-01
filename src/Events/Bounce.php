<?php

declare(strict_types=1);

namespace Mailset\Events;

use Mailset\Internal\Wire;

/** How a message came back. */
final class Bounce
{
    public function __construct(
        /**
         * `hard` won't change; `soft` may go on a later try.
         *
         * @var 'hard'|'soft'|string
         */
        public readonly string $kind,
        /**
         * How it reads: `mailbox` and `domain` mean the address can't get
         * mail; others are `full`, `too_large`, `policy`, `suppressed` and
         * `other`.
         *
         * @var 'mailbox'|'domain'|'full'|'too_large'|'policy'|'suppressed'|'other'|string
         */
        public readonly string $class,
        /** The receiving server's reply, or for `suppressed`, Mailset's words. */
        public readonly string $reason,
    ) {
    }

    /** @param array<array-key, mixed> $raw */
    public static function fromArray(array $raw): self
    {
        return new self(
            kind: Wire::string($raw['kind'] ?? null),
            class: Wire::string($raw['class'] ?? null),
            reason: Wire::string($raw['reason'] ?? null),
        );
    }
}
