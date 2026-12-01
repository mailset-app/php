<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Device, as Mailset answers it. */
final class Device implements \JsonSerializable
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly DeviceKind|string $kind,
        public readonly int $createdAt,
        public readonly int $lastSeenAt,
        public readonly bool $current,
        /**
         * Where the device last connected from. Null until it has, or when
         * nothing says.
         */
        public readonly ?string $ip,
        public readonly ?string $location,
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
            kind: Wire::enum(DeviceKind::class, $data['kind'] ?? null),
            createdAt: Wire::int($data['createdAt'] ?? null),
            lastSeenAt: Wire::int($data['lastSeenAt'] ?? null),
            current: Wire::bool($data['current'] ?? null),
            ip: isset($data['ip']) ? Wire::string($data['ip']) : null,
            location: isset($data['location']) ? Wire::string($data['location']) : null,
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
            'kind' => $this->kind,
            'createdAt' => $this->createdAt,
            'lastSeenAt' => $this->lastSeenAt,
            'current' => $this->current,
            'ip' => $this->ip,
            'location' => $this->location,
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
