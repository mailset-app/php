<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** MemberPlanSeatFreed, as Mailset answers it. */
final class MemberPlanSeatFreed implements \JsonSerializable
{
    public function __construct(
        public readonly int $cents,
        public readonly MemberPlanSeatFreedInterval|string $interval,
        public readonly string $currency,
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
            cents: Wire::int($data['cents'] ?? null),
            interval: Wire::enum(MemberPlanSeatFreedInterval::class, $data['interval'] ?? null),
            currency: Wire::string($data['currency'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'cents' => $this->cents,
            'interval' => $this->interval,
            'currency' => $this->currency,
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
