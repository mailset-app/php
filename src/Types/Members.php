<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Members, as Mailset answers it. */
final class Members implements \JsonSerializable
{
    public function __construct(
        public readonly int $count,
        /** Invites nobody has accepted yet. They count once they join. */
        public readonly int $invited,
        /** What the plan includes. Null: no count applies. */
        public readonly ?int $included,
        /**
         * Past this an invite is refused (a trial, a plan arranged with
         * Mailset). Null: seats instead.
         */
        public readonly ?int $cap,
        /** Seats past the included members, billed on the subscription. */
        public readonly int $extra,
        /**
         * What one more costs, a month or a year (`interval`). Null: none is
         * charged.
         */
        public readonly ?int $seatCents,
    ) {
    }

    /**
     * Reads it from Mailset's JSON, decoded as arrays. An unknown field is
     * ignored and a missing optional one is null.
     *
     * @param array<array-key, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            count: Wire::int($data['count'] ?? null),
            invited: Wire::int($data['invited'] ?? null),
            included: isset($data['included']) ? Wire::int($data['included']) : null,
            cap: isset($data['cap']) ? Wire::int($data['cap']) : null,
            extra: Wire::int($data['extra'] ?? null),
            seatCents: isset($data['seatCents']) ? Wire::int($data['seatCents']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'count' => $this->count,
            'invited' => $this->invited,
            'included' => $this->included,
            'cap' => $this->cap,
            'extra' => $this->extra,
            'seatCents' => $this->seatCents,
        ];

        return (object) $out;
    }

    /**
     * The answer as plain arrays, with the API's own field names.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Wire::toArray($this);
    }
}
