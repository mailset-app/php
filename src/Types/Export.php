<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Export, as Mailset answers it. */
final class Export implements \JsonSerializable
{
    public function __construct(
        public readonly string $id,
        public readonly ExportState|string $state,
        /** Messages written, and how many there are to write. */
        public readonly int $done,
        public readonly int $total,
        public readonly int $skipped,
        public readonly int $bytes,
        public readonly ?string $reason,
        public readonly int $createdAt,
        public readonly ?int $finishedAt,
        /** When the archive is deleted. */
        public readonly ?int $expiresAt,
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
            state: Wire::enum(ExportState::class, $data['state'] ?? null),
            done: Wire::int($data['done'] ?? null),
            total: Wire::int($data['total'] ?? null),
            skipped: Wire::int($data['skipped'] ?? null),
            bytes: Wire::int($data['bytes'] ?? null),
            reason: isset($data['reason']) ? Wire::string($data['reason']) : null,
            createdAt: Wire::int($data['createdAt'] ?? null),
            finishedAt: isset($data['finishedAt']) ? Wire::int($data['finishedAt']) : null,
            expiresAt: isset($data['expiresAt']) ? Wire::int($data['expiresAt']) : null,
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
            'state' => $this->state,
            'done' => $this->done,
            'total' => $this->total,
            'skipped' => $this->skipped,
            'bytes' => $this->bytes,
            'reason' => $this->reason,
            'createdAt' => $this->createdAt,
            'finishedAt' => $this->finishedAt,
            'expiresAt' => $this->expiresAt,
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
