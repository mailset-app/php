<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** OrgRef, as Mailset answers it. */
final class OrgRef implements \JsonSerializable
{
    public function __construct(
        /** The org’s id: what `--org` takes. */
        public readonly string $id,
        /** The org’s name, as its people see it. */
        public readonly string $name,
        /** Your role in it: `owner`, `admin` or `member`. */
        public readonly Role|string $role,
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
            role: Wire::enum(Role::class, $data['role'] ?? null),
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
            'role' => $this->role,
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
