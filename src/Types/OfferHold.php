<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** OfferHold, as Mailset answers it. */
final class OfferHold implements \JsonSerializable
{
    public function __construct(
        public readonly string $code,
        public readonly string $name,
        public readonly float $percent,
        public readonly int $months,
        public readonly int $claimedAt,
        /** A UTC midnight: Checkout takes the offer off until then. */
        public readonly int $redeemBy,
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
            code: Wire::string($data['code'] ?? null),
            name: Wire::string($data['name'] ?? null),
            percent: Wire::float($data['percent'] ?? null),
            months: Wire::int($data['months'] ?? null),
            claimedAt: Wire::int($data['claimedAt'] ?? null),
            redeemBy: Wire::int($data['redeemBy'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'code' => $this->code,
            'name' => $this->name,
            'percent' => $this->percent,
            'months' => $this->months,
            'claimedAt' => $this->claimedAt,
            'redeemBy' => $this->redeemBy,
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
