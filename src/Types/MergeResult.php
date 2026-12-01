<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** MergeResult, as Mailset answers it. */
final class MergeResult implements \JsonSerializable
{
    public function __construct(
        /** Contacts folded into another and gone. */
        public readonly int $removed,
        /**
         * Who was left standing.
         *
         * @var list<string>
         */
        public readonly array $kept,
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
            removed: Wire::int($data['removed'] ?? null),
            kept: Wire::list($data['kept'] ?? null, Wire::string(...)),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'removed' => $this->removed,
            'kept' => $this->kept,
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
