<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** PlanChange, as Mailset answers it. */
final class PlanChange implements \JsonSerializable
{
    public function __construct(
        public readonly RecordPurpose|string $purpose,
        public readonly RecordType|string $type,
        public readonly string $host,
        public readonly ?string $from,
        public readonly string $to,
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
            purpose: Wire::enum(RecordPurpose::class, $data['purpose'] ?? null),
            type: Wire::enum(RecordType::class, $data['type'] ?? null),
            host: Wire::string($data['host'] ?? null),
            from: isset($data['from']) ? Wire::string($data['from']) : null,
            to: Wire::string($data['to'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'purpose' => $this->purpose,
            'type' => $this->type,
            'host' => $this->host,
            'from' => $this->from,
            'to' => $this->to,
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
