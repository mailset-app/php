<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** LedgerLine, as Mailset answers it. */
final class LedgerLine implements \JsonSerializable
{
    public function __construct(
        public readonly string $id,
        public readonly int $at,
        public readonly LedgerLineKind|string $kind,
        public readonly int $micros,
        public readonly string $reason,
        /**
         * The usage or payment it’s for: `ai:<day>`, `storage:<day>`,
         * `emails:<day>`, or a payment’s id.
         */
        public readonly string $ref,
        /** A credit’s end. */
        public readonly ?int $expiresAt,
        /**
         * A link to a payment’s invoice PDF or receipt page, once the receipt
         * went. When Mailset leaves it out (a server from before it), it reads
         * as null.
         */
        public readonly ?string $receipt,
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
            id: Wire::string($data['id'] ?? null),
            at: Wire::int($data['at'] ?? null),
            kind: Wire::enum(LedgerLineKind::class, $data['kind'] ?? null),
            micros: Wire::int($data['micros'] ?? null),
            reason: Wire::string($data['reason'] ?? null),
            ref: Wire::string($data['ref'] ?? null),
            expiresAt: isset($data['expiresAt']) ? Wire::int($data['expiresAt']) : null,
            receipt: isset($data['receipt']) ? Wire::string($data['receipt']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'id' => $this->id,
            'at' => $this->at,
            'kind' => $this->kind,
            'micros' => $this->micros,
            'reason' => $this->reason,
            'ref' => $this->ref,
            'expiresAt' => $this->expiresAt,
            'receipt' => $this->receipt,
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
