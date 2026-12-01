<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** BillingUsageEmails, as Mailset answers it. */
final class BillingUsageEmails implements \JsonSerializable
{
    public function __construct(
        /**
         * Recipients outside the org’s own domains this month. Incoming and
         * internal mail never count.
         */
        public readonly int $outside,
        public readonly ?int $allowance,
        public readonly int $over,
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
            outside: Wire::int($data['outside'] ?? null),
            allowance: isset($data['allowance']) ? Wire::int($data['allowance']) : null,
            over: Wire::int($data['over'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'outside' => $this->outside,
            'allowance' => $this->allowance,
            'over' => $this->over,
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
