<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** InviteRow, as Mailset answers it. */
final class InviteRow implements \JsonSerializable
{
    public function __construct(
        public readonly string $id,
        public readonly string $email,
        public readonly Role|string $role,
        public readonly int $createdAt,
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
            email: Wire::string($data['email'] ?? null),
            role: Wire::enum(Role::class, $data['role'] ?? null),
            createdAt: Wire::int($data['createdAt'] ?? null),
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
            'email' => $this->email,
            'role' => $this->role,
            'createdAt' => $this->createdAt,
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
