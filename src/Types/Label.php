<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Label, as Mailset answers it. */
final class Label implements \JsonSerializable
{
    public function __construct(
        /** The label’s name. */
        public readonly string $name,
        /** Its color. */
        public readonly LabelColor|string $color,
        /** Conversations carrying it, outside Trash and Junk. */
        public readonly int $count,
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
            color: Wire::enum(LabelColor::class, $data['color'] ?? null),
            count: Wire::int($data['count'] ?? null),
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
            'color' => $this->color,
            'count' => $this->count,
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
