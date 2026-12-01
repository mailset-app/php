<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Block, as Mailset answers it. */
final class Block implements \JsonSerializable
{
    public function __construct(
        /** The mailbox the block is on. */
        public readonly string $mailbox,
        /** The blocked sender. */
        public readonly string $address,
        /** When they were blocked, in milliseconds since 1970. */
        public readonly int $createdAt,
        /** How many of their messages were discarded since. */
        public readonly int $discarded,
        /**
         * Whether they were asked to stop sending, too. Null for an older
         * block.
         */
        public readonly UnsubscribeState|string|null $unsubscribe,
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
            mailbox: Wire::string($data['mailbox'] ?? null),
            address: Wire::string($data['address'] ?? null),
            createdAt: Wire::int($data['createdAt'] ?? null),
            discarded: Wire::int($data['discarded'] ?? null),
            unsubscribe: isset($data['unsubscribe']) ? Wire::enum(UnsubscribeState::class, $data['unsubscribe']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'mailbox' => $this->mailbox,
            'address' => $this->address,
            'createdAt' => $this->createdAt,
            'discarded' => $this->discarded,
            'unsubscribe' => $this->unsubscribe,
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
