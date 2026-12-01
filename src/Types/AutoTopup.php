<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** AutoTopup, as Mailset answers it. */
final class AutoTopup implements \JsonSerializable
{
    public function __construct(
        public readonly bool $on,
        public readonly int $thresholdMicros,
        public readonly int $amountMicros,
        /** The most auto top-ups may charge in a calendar month. */
        public readonly int $ceilingMicros,
        public readonly int $usedThisMonthMicros,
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
            on: Wire::bool($data['on'] ?? null),
            thresholdMicros: Wire::int($data['thresholdMicros'] ?? null),
            amountMicros: Wire::int($data['amountMicros'] ?? null),
            ceilingMicros: Wire::int($data['ceilingMicros'] ?? null),
            usedThisMonthMicros: Wire::int($data['usedThisMonthMicros'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'on' => $this->on,
            'thresholdMicros' => $this->thresholdMicros,
            'amountMicros' => $this->amountMicros,
            'ceilingMicros' => $this->ceilingMicros,
            'usedThisMonthMicros' => $this->usedThisMonthMicros,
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
