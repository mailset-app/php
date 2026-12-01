<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** BillingUsage, as Mailset answers it. */
final class BillingUsage implements \JsonSerializable
{
    public function __construct(
        /** The calendar month in UTC: its first instant and the next month’s. */
        public readonly int $periodStart,
        public readonly int $periodEnd,
        public readonly BillingUsageAi $ai,
        public readonly BillingUsageStorage $storage,
        public readonly BillingUsageEmails $emails,
        /**
         * What this month’s use past the allowances costs so far: drawn, and
         * not yet.
         */
        public readonly int $owedMicros,
        /** Pay as you go draws it from the balance. */
        public readonly bool $billed,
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
            periodStart: Wire::int($data['periodStart'] ?? null),
            periodEnd: Wire::int($data['periodEnd'] ?? null),
            ai: BillingUsageAi::fromArray(Wire::object($data['ai'] ?? null)),
            storage: BillingUsageStorage::fromArray(Wire::object($data['storage'] ?? null)),
            emails: BillingUsageEmails::fromArray(Wire::object($data['emails'] ?? null)),
            owedMicros: Wire::int($data['owedMicros'] ?? null),
            billed: Wire::bool($data['billed'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'periodStart' => $this->periodStart,
            'periodEnd' => $this->periodEnd,
            'ai' => $this->ai,
            'storage' => $this->storage,
            'emails' => $this->emails,
            'owedMicros' => $this->owedMicros,
            'billed' => $this->billed,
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
