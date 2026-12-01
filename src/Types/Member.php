<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Member, as Mailset answers it. */
final class Member implements \JsonSerializable
{
    public function __construct(
        public readonly string $userId,
        public readonly string $email,
        public readonly ?string $name,
        public readonly Role|string $role,
        public readonly int $joinedAt,
        /**
         * Can’t sign in, and their mailboxes are closed to them, until
         * reactivated.
         */
        public readonly bool $deactivated,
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
            userId: Wire::string($data['userId'] ?? null),
            email: Wire::string($data['email'] ?? null),
            name: isset($data['name']) ? Wire::string($data['name']) : null,
            role: Wire::enum(Role::class, $data['role'] ?? null),
            joinedAt: Wire::int($data['joinedAt'] ?? null),
            deactivated: Wire::bool($data['deactivated'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'userId' => $this->userId,
            'email' => $this->email,
            'name' => $this->name,
            'role' => $this->role,
            'joinedAt' => $this->joinedAt,
            'deactivated' => $this->deactivated,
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
