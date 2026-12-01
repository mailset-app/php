<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Attachment, as Mailset answers it. */
final class Attachment implements \JsonSerializable
{
    public function __construct(
        /** The file’s id, for `attachments.get`. */
        public readonly string $id,
        /** Its file name. */
        public readonly string $name,
        /** Its media type. */
        public readonly string $contentType,
        /** Its size in bytes. */
        public readonly int $size,
        /** It is shown inside the message, like a picture in the text. */
        public readonly bool $inline,
        /** What the virus scan said. */
        public readonly AttachmentScan|string $scan,
        /** Why it wasn’t kept, when it wasn’t. */
        public readonly ?string $skipped,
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
            name: Wire::string($data['name'] ?? null),
            contentType: Wire::string($data['contentType'] ?? null),
            size: Wire::int($data['size'] ?? null),
            inline: Wire::bool($data['inline'] ?? null),
            scan: Wire::enum(AttachmentScan::class, $data['scan'] ?? null),
            skipped: isset($data['skipped']) ? Wire::string($data['skipped']) : null,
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
            'name' => $this->name,
            'contentType' => $this->contentType,
            'size' => $this->size,
            'inline' => $this->inline,
            'scan' => $this->scan,
            'skipped' => $this->skipped,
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
