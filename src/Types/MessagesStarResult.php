<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** MessagesStarResult, as Mailset answers it. */
final class MessagesStarResult implements \JsonSerializable
{
    public function __construct(
        /** The conversation it’s in. */
        public readonly string $threadId,
        /** Whether the conversation is still starred. */
        public readonly bool $starred,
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
            threadId: Wire::string($data['threadId'] ?? null),
            starred: Wire::bool($data['starred'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'threadId' => $this->threadId,
            'starred' => $this->starred,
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
