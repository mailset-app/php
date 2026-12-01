<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** MessagesDeleteResult, as Mailset answers it. */
final class MessagesDeleteResult implements \JsonSerializable
{
    public function __construct(
        /** The conversation it was in. */
        public readonly string $threadId,
        /**
         * True when it was the conversation’s last message, so the
         * conversation went too.
         */
        public readonly bool $threadRemoved,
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
            threadRemoved: Wire::bool($data['threadRemoved'] ?? null),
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
            'threadRemoved' => $this->threadRemoved,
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
