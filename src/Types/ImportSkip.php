<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** ImportSkip, as Mailset answers it. */
final class ImportSkip implements \JsonSerializable
{
    public function __construct(
        /** The row or card it was, counting from 1. */
        public readonly int $at,
        /** What’s known of it, so you can find it in your file. */
        public readonly string $who,
        public readonly string $reason,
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
            at: Wire::int($data['at'] ?? null),
            who: Wire::string($data['who'] ?? null),
            reason: Wire::string($data['reason'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'at' => $this->at,
            'who' => $this->who,
            'reason' => $this->reason,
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
