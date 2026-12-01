<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** BrandLogoProvider, as Mailset answers it. */
final class BrandLogoProvider implements \JsonSerializable
{
    public function __construct(
        public readonly BrandLogoProviderId|string $id,
        public readonly string $name,
        public readonly BrandLogoProviderState|string $state,
        public readonly string $note,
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
            id: Wire::enum(BrandLogoProviderId::class, $data['id'] ?? null),
            name: Wire::string($data['name'] ?? null),
            state: Wire::enum(BrandLogoProviderState::class, $data['state'] ?? null),
            note: Wire::string($data['note'] ?? null),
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
            'state' => $this->state,
            'note' => $this->note,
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
