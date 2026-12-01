<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** PersonRef, as Mailset answers it. */
final class PersonRef implements \JsonSerializable
{
    public function __construct(
        /** Their address. */
        public readonly string $email,
        /** Their name, or null when they have none. */
        public readonly ?string $name,
        /** Their org deactivated them. Present only when true. Always true. */
        public readonly ?bool $deactivated = null,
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
            email: Wire::string($data['email'] ?? null),
            name: isset($data['name']) ? Wire::string($data['name']) : null,
            deactivated: isset($data['deactivated']) ? Wire::bool($data['deactivated']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'email' => $this->email,
            'name' => $this->name,
        ];
        if ($this->deactivated !== null) {
            $out['deactivated'] = $this->deactivated;
        }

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
