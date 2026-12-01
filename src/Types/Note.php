<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Note, as Mailset answers it. */
final class Note implements \JsonSerializable
{
    public function __construct(
        /** The note’s id. */
        public readonly string $id,
        /** Who wrote it, or null when they are gone. */
        public readonly ?PersonRef $author,
        /** What it says. */
        public readonly string $text,
        /** When it was written, in milliseconds since 1970. */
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
            id: Wire::string($data['id'] ?? null),
            author: isset($data['author']) ? PersonRef::fromArray(Wire::object($data['author'])) : null,
            text: Wire::string($data['text'] ?? null),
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
            'id' => $this->id,
            'author' => $this->author,
            'text' => $this->text,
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
