<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** OtherContact, as Mailset answers it. */
final class OtherContact implements \JsonSerializable
{
    public function __construct(
        public readonly string $email,
        public readonly string $name,
        /** How many times you’ve exchanged mail with them. */
        public readonly int $count,
        public readonly int $lastAt,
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
            email: Wire::string($data['email'] ?? null),
            name: Wire::string($data['name'] ?? null),
            count: Wire::int($data['count'] ?? null),
            lastAt: Wire::int($data['lastAt'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'email' => $this->email,
            'name' => $this->name,
            'count' => $this->count,
            'lastAt' => $this->lastAt,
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
