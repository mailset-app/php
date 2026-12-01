<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** PushDevice, as Mailset answers it. */
final class PushDevice implements \JsonSerializable
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly PushDeviceService|string $service,
        public readonly string $timeZone,
        public readonly bool $current,
        public readonly int $createdAt,
        public readonly ?int $lastSentAt,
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
            name: Wire::string($data['name'] ?? null),
            service: Wire::enum(PushDeviceService::class, $data['service'] ?? null),
            timeZone: Wire::string($data['timeZone'] ?? null),
            current: Wire::bool($data['current'] ?? null),
            createdAt: Wire::int($data['createdAt'] ?? null),
            lastSentAt: isset($data['lastSentAt']) ? Wire::int($data['lastSentAt']) : null,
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
            'name' => $this->name,
            'service' => $this->service,
            'timeZone' => $this->timeZone,
            'current' => $this->current,
            'createdAt' => $this->createdAt,
            'lastSentAt' => $this->lastSentAt,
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
