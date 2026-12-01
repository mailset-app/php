<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** SenderPhotoSet, as Mailset answers it. */
final class SenderPhotoSet implements \JsonSerializable
{
    public function __construct(
        public readonly string $address,
        public readonly string $visibility,
        public readonly string $guide,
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
            visibility: Wire::string($data['visibility'] ?? null),
            guide: Wire::string($data['guide'] ?? null),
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
            'visibility' => $this->visibility,
            'guide' => $this->guide,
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
