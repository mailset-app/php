<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** The device, token or app key this call is signed in as. */
final class MeDevice implements \JsonSerializable
{
    public function __construct(
        /** The device’s id. */
        public readonly string $id,
        /** Its name: “Safari on iPhone”, or the name an app or token was given. */
        public readonly string $name,
        /**
         * What it is: a `browser`, the `cli`, an API `token`, an `app` with a
         * key, or the iPhone app (`phone`).
         */
        public readonly DeviceKind|string $kind,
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
