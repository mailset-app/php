<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Audit, as Mailset answers it. */
final class Audit implements \JsonSerializable
{
    public function __construct(
        public readonly string $id,
        public readonly string $kind,
        public readonly string $target,
        public readonly ?string $actor,
        public readonly int $at,
        /** Where it was done from, for the events that record that. */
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
            kind: Wire::string($data['kind'] ?? null),
            target: Wire::string($data['target'] ?? null),
            actor: isset($data['actor']) ? Wire::string($data['actor']) : null,
            at: Wire::int($data['at'] ?? null),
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
            'kind' => $this->kind,
            'target' => $this->target,
            'actor' => $this->actor,
            'at' => $this->at,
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
