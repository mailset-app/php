<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** LeftoverProvider, as Mailset answers it. */
final class LeftoverProvider implements \JsonSerializable
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        /** Messages it sent as the domain. Null when Mailset couldn’t check. */
        public readonly ?int $sent,
        /**
         * Why it couldn’t: no reports naming senders, or nothing it left shows
         * in one.
         */
        public readonly LeftoverProviderUnchecked|string|null $unchecked,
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
            sent: isset($data['sent']) ? Wire::int($data['sent']) : null,
            unchecked: isset($data['unchecked']) ? Wire::enum(LeftoverProviderUnchecked::class, $data['unchecked']) : null,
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
            'sent' => $this->sent,
            'unchecked' => $this->unchecked,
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
