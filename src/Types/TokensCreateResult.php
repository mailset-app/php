<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** TokensCreateResult, as Mailset answers it. */
final class TokensCreateResult implements \JsonSerializable
{
    public function __construct(
        /** The token’s id: what `tokens revoke` takes. */
        public readonly string $id,
        /** The name it was given. */
        public readonly string $name,
        /** The token itself, shown this once. It starts with `mst_`. */
        public readonly string $token,
        /** When it stops working, in ms since the epoch: a year from now. */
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
            token: Wire::string($data['token'] ?? null),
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
            'token' => $this->token,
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
