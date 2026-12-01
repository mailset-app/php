<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** KeptLeftover, as Mailset answers it. */
final class KeptLeftover implements \JsonSerializable
{
    public function __construct(
        /** What `--drop-leftovers` calls it: `sparkpost`. */
        public readonly string $providerId,
        public readonly string $provider,
        public readonly LeftoverKind|string $kind,
        public readonly string $type,
        public readonly string $host,
        public readonly string $value,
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
            providerId: Wire::string($data['providerId'] ?? null),
            provider: Wire::string($data['provider'] ?? null),
            kind: Wire::enum(LeftoverKind::class, $data['kind'] ?? null),
            type: Wire::string($data['type'] ?? null),
            host: Wire::string($data['host'] ?? null),
            value: Wire::string($data['value'] ?? null),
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
            'providerId' => $this->providerId,
            'provider' => $this->provider,
            'kind' => $this->kind,
            'type' => $this->type,
            'host' => $this->host,
            'value' => $this->value,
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
