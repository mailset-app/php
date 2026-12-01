<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** MailboxesAddResult, as Mailset answers it. */
final class MailboxesAddResult implements \JsonSerializable
{
    public function __construct(
        /** The mailbox’s id. */
        public readonly string $id,
        /** Its address. */
        public readonly string $address,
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
            address: Wire::string($data['address'] ?? null),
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
            'address' => $this->address,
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
