<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** MailboxesReceivingResult, as Mailset answers it. */
final class MailboxesReceivingResult implements \JsonSerializable
{
    public function __construct(
        /** The mailbox’s address. */
        public readonly string $address,
        /** Whether it accepts new mail now. */
        public readonly bool $receiving,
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
            receiving: Wire::bool($data['receiving'] ?? null),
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
            'receiving' => $this->receiving,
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
