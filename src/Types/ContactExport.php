<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** ContactExport, as Mailset answers it. */
final class ContactExport implements \JsonSerializable
{
    public function __construct(
        public readonly ContactsExportParamsFormat|string $format,
        public readonly string $filename,
        public readonly string $contentType,
        public readonly int $count,
        /** Photos left out of the vCard to keep the file a sensible size. */
        public readonly int $photosOmitted,
        public readonly string $text,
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
            format: Wire::enum(ContactsExportParamsFormat::class, $data['format'] ?? null),
            filename: Wire::string($data['filename'] ?? null),
            contentType: Wire::string($data['contentType'] ?? null),
            count: Wire::int($data['count'] ?? null),
            photosOmitted: Wire::int($data['photosOmitted'] ?? null),
            text: Wire::string($data['text'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'format' => $this->format,
            'filename' => $this->filename,
            'contentType' => $this->contentType,
            'count' => $this->count,
            'photosOmitted' => $this->photosOmitted,
            'text' => $this->text,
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
