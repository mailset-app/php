<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** AvatarsSetResult, as Mailset answers it. */
final class AvatarsSetResult implements \JsonSerializable
{
    public function __construct(
        /** The mailbox’s address. */
        public readonly string $address,
        /** A short-lived URL for the picture. */
        public readonly string $picture,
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
            address: Wire::string($data['address'] ?? null),
            picture: Wire::string($data['picture'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'address' => $this->address,
            'picture' => $this->picture,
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
