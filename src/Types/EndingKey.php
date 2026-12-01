<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** EndingKey, as Mailset answers it. */
final class EndingKey implements \JsonSerializable
{
    public function __construct(
        public readonly string $name,
        public readonly string $sendsAs,
        public readonly int $lastUsedAt,
        public readonly bool $inUse,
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
            sendsAs: Wire::string($data['sendsAs'] ?? null),
            lastUsedAt: Wire::int($data['lastUsedAt'] ?? null),
            inUse: Wire::bool($data['inUse'] ?? null),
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
            'sendsAs' => $this->sendsAs,
            'lastUsedAt' => $this->lastUsedAt,
            'inUse' => $this->inUse,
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
