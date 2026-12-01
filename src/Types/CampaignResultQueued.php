<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** One shape of CampaignResult. */
final class CampaignResultQueued extends CampaignResult
{
    public function __construct(
        /** Your id for the recipient, as given. */
        public readonly string $recipient,
        /** Mailset’s id for the message. Its events carry it as `message`. */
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
            recipient: Wire::string($data['recipient'] ?? null),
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
            'recipient' => $this->recipient,
            'id' => $this->id,
            'state' => $this->state,
        ];

        return (object) $out;
    }
}
