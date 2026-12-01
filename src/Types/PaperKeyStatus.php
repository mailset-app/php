<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** PaperKeyStatus, as Mailset answers it. */
final class PaperKeyStatus implements \JsonSerializable
{
    public function __construct(
        /** Enough to compare with the paper. Null: the org has no paper key. */
        public readonly ?string $fingerprint,
        /** When an owner left. Null: nothing asks for a new key. */
        public readonly ?int $neededSince,
        public readonly bool $rotating,
        public readonly int $done,
        public readonly int $total,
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
            fingerprint: isset($data['fingerprint']) ? Wire::string($data['fingerprint']) : null,
            neededSince: isset($data['neededSince']) ? Wire::int($data['neededSince']) : null,
            rotating: Wire::bool($data['rotating'] ?? null),
            done: Wire::int($data['done'] ?? null),
            total: Wire::int($data['total'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'fingerprint' => $this->fingerprint,
            'neededSince' => $this->neededSince,
            'rotating' => $this->rotating,
            'done' => $this->done,
            'total' => $this->total,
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
