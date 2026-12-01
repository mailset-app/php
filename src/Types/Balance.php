<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Balance, as Mailset answers it. */
final class Balance implements \JsonSerializable
{
    public function __construct(
        /** What the ledger holds. */
        public readonly int $micros,
        /** Usage not drawn yet (today’s, mostly). */
        public readonly int $pendingMicros,
        /**
         * What draws see: the ledger less what’s pending, or zero after a
         * failed charge.
         */
        public readonly int $availableMicros,
        /** A charge failed and hasn’t gone through since. */
        public readonly bool $failed,
        public readonly ?int $retryAt,
        /** Credit that expires in the next 30 days. */
        public readonly int $expiringMicros,
        /** A card is saved, so auto top-ups can charge it. */
        public readonly bool $cardSaved,
        public readonly AutoTopup $autoTopup,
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
            micros: Wire::int($data['micros'] ?? null),
            pendingMicros: Wire::int($data['pendingMicros'] ?? null),
            availableMicros: Wire::int($data['availableMicros'] ?? null),
            failed: Wire::bool($data['failed'] ?? null),
            retryAt: isset($data['retryAt']) ? Wire::int($data['retryAt']) : null,
            expiringMicros: Wire::int($data['expiringMicros'] ?? null),
            cardSaved: Wire::bool($data['cardSaved'] ?? null),
            autoTopup: AutoTopup::fromArray(Wire::object($data['autoTopup'] ?? null)),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'micros' => $this->micros,
            'pendingMicros' => $this->pendingMicros,
            'availableMicros' => $this->availableMicros,
            'failed' => $this->failed,
            'retryAt' => $this->retryAt,
            'expiringMicros' => $this->expiringMicros,
            'cardSaved' => $this->cardSaved,
            'autoTopup' => $this->autoTopup,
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
