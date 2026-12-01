<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** ContactOtherItem, as Mailset answers it. */
final class ContactOtherItem implements \JsonSerializable
{
    public function __construct(
        /** The address, number, URL or text. */
        public readonly string $value,
        /** What it’s for: `work`, `home`. Empty when unlabelled. */
        public readonly string $label,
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
            value: Wire::string($data['value'] ?? null),
            label: Wire::string($data['label'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'value' => $this->value,
            'label' => $this->label,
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
