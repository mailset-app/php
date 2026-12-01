<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** BillingUsageStorage, as Mailset answers it. */
final class BillingUsageStorage implements \JsonSerializable
{
    public function __construct(
        /** The latest daily count. */
        public readonly int $bytes,
        /** Null: no prices here, so nothing is included or over. */
        public readonly ?int $includedBytes,
        /** GB-months past what’s included, so far this month. */
        public readonly float $overGbMonths,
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
            bytes: Wire::int($data['bytes'] ?? null),
            includedBytes: isset($data['includedBytes']) ? Wire::int($data['includedBytes']) : null,
            overGbMonths: Wire::float($data['overGbMonths'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'bytes' => $this->bytes,
            'includedBytes' => $this->includedBytes,
            'overGbMonths' => $this->overGbMonths,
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
