<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** ThreadsCountResult, as Mailset answers it. */
final class ThreadsCountResult implements \JsonSerializable
{
    public function __construct(
        /** How many conversations the list holds. */
        public readonly int $count,
        /** A search stopped counting at `count`: it found more. */
        public readonly bool $capped,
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
            count: Wire::int($data['count'] ?? null),
            capped: Wire::bool($data['capped'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'count' => $this->count,
            'capped' => $this->capped,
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
