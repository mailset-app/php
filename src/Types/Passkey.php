<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Passkey, as Mailset answers it. */
final class Passkey implements \JsonSerializable
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        /**
         * Synced across the person’s devices by their password manager or
         * iCloud.
         */
        public readonly bool $synced,
        public readonly int $createdAt,
        public readonly ?int $lastUsedAt,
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
            name: Wire::string($data['name'] ?? null),
            synced: Wire::bool($data['synced'] ?? null),
            createdAt: Wire::int($data['createdAt'] ?? null),
            lastUsedAt: isset($data['lastUsedAt']) ? Wire::int($data['lastUsedAt']) : null,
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
            'name' => $this->name,
            'synced' => $this->synced,
            'createdAt' => $this->createdAt,
            'lastUsedAt' => $this->lastUsedAt,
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
