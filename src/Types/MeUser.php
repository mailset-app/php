<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** The account signed in. */
final class MeUser implements \JsonSerializable
{
    public function __construct(
        /** The account’s id. */
        public readonly string $id,
        /** The address they sign in with. */
        public readonly string $email,
        /** Their name. Null when they haven’t given one. */
        public readonly ?string $name,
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
            name: isset($data['name']) ? Wire::string($data['name']) : null,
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
            'name' => $this->name,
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
