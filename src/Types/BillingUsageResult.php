<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** BillingUsageResult, as Mailset answers it. */
final class BillingUsageResult implements \JsonSerializable
{
    public function __construct(
        public readonly BillingUsage $usage,
        public readonly ?BillingPrices $prices,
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
            usage: BillingUsage::fromArray(Wire::object($data['usage'] ?? null)),
            prices: isset($data['prices']) ? BillingPrices::fromArray(Wire::object($data['prices'])) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'usage' => $this->usage,
            'prices' => $this->prices,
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
