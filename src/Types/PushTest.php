<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** PushTest, as Mailset answers it. */
final class PushTest implements \JsonSerializable
{
    public function __construct(
        public readonly int $sent,
        public readonly int $failed,
        /** Devices the push service no longer knows, now forgotten. */
        public readonly int $removed,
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
            sent: Wire::int($data['sent'] ?? null),
            failed: Wire::int($data['failed'] ?? null),
            removed: Wire::int($data['removed'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'sent' => $this->sent,
            'failed' => $this->failed,
            'removed' => $this->removed,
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
