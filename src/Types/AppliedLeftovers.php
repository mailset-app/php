<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** AppliedLeftovers, as Mailset answers it. */
final class AppliedLeftovers implements \JsonSerializable
{
    public function __construct(
        /**
         * @var list<Leftover>
         */
        public readonly array $removed,
        /**
         * @var list<KeptLeftover>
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
            removed: Wire::list($data['removed'] ?? null, static fn (mixed $value) => Leftover::fromArray(Wire::object($value))),
            kept: Wire::list($data['kept'] ?? null, static fn (mixed $value) => KeptLeftover::fromArray(Wire::object($value))),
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
