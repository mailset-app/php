<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** One shape of SendingResult. */
final class SendingResultQueued extends SendingResult
{
    public function __construct(
        /** The envelope address. */
        public readonly string $address,
        /**
         * Mailset’s id for this address’s copy. Its events carry it as
         * `message`.
         */
        public readonly string $id,
        /** `queued`: it will go. Always "queued". */
        public readonly string $state,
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
            id: Wire::string($data['id'] ?? null),
            state: Wire::string($data['state'] ?? null),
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
            'id' => $this->id,
            'state' => $this->state,
        ];

        return (object) $out;
    }
}
