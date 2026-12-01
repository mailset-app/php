<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Token, as Mailset answers it. */
final class Token implements \JsonSerializable
{
    public function __construct(
        /** The token’s id: what `tokens revoke` takes. */
        public readonly string $id,
        /** The name it was given. */
        public readonly string $name,
        /** When it was made, in ms since the epoch. */
        public readonly int $createdAt,
        /** When it last made a call, in ms since the epoch. */
        public readonly int $lastSeenAt,
        /** When it stops working, in ms since the epoch. */
        public readonly int $expiresAt,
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
            createdAt: Wire::int($data['createdAt'] ?? null),
            lastSeenAt: Wire::int($data['lastSeenAt'] ?? null),
            expiresAt: Wire::int($data['expiresAt'] ?? null),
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
            'createdAt' => $this->createdAt,
            'lastSeenAt' => $this->lastSeenAt,
            'expiresAt' => $this->expiresAt,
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
