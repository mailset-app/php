<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** BillingUsageAi, as Mailset answers it. */
final class BillingUsageAi implements \JsonSerializable
{
    public function __construct(
        /** Mailset’s AI this month at its price list. */
        public readonly int $priceMicros,
        /**
         * The month’s AI credit. Null: none limits it (no prices here, or
         * Mailset’s own org).
         */
        public readonly ?int $creditMicros,
        public readonly int $overMicros,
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
            priceMicros: Wire::int($data['priceMicros'] ?? null),
            creditMicros: isset($data['creditMicros']) ? Wire::int($data['creditMicros']) : null,
            overMicros: Wire::int($data['overMicros'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'priceMicros' => $this->priceMicros,
            'creditMicros' => $this->creditMicros,
            'overMicros' => $this->overMicros,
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
