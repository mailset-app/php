<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** AttachmentsGetResult, as Mailset answers it. */
final class AttachmentsGetResult implements \JsonSerializable
{
    public function __construct(
        /** The file’s name. */
        public readonly string $name,
        /** Its media type, as the message declared it. */
        public readonly string $contentType,
        /** Its size in bytes. */
        public readonly int $size,
        /** The file, base64. */
        public readonly string $data,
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
            name: Wire::string($data['name'] ?? null),
            contentType: Wire::string($data['contentType'] ?? null),
            size: Wire::int($data['size'] ?? null),
            data: Wire::string($data['data'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'name' => $this->name,
            'contentType' => $this->contentType,
            'size' => $this->size,
            'data' => $this->data,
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
