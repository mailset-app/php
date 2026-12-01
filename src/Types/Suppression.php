<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Suppression, as Mailset answers it. */
final class Suppression implements \JsonSerializable
{
    public function __construct(
        /** The address the domain won’t write to. */
        public readonly string $address,
        /**
         * `bounced` (a hard bounce of class `mailbox`, `domain` or
         * `suppressed`) or `complained` (a spam report).
         */
        public readonly string $reason,
        /** When it was suppressed, in ms since the epoch. */
        public readonly int $at,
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
            reason: Wire::string($data['reason'] ?? null),
            at: Wire::int($data['at'] ?? null),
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
            'reason' => $this->reason,
            'at' => $this->at,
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
