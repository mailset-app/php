<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** The org whose campaigns it runs, for a campaigns key. Null for any other. */
final class KeyStatusCampaigns implements \JsonSerializable
{
    public function __construct(
        /** The org’s id. */
        public readonly string $org,
        /** The org’s name. */
        public readonly string $name,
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
            org: Wire::string($data['org'] ?? null),
            name: Wire::string($data['name'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'org' => $this->org,
            'name' => $this->name,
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
