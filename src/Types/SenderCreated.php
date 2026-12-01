<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** SenderCreated, as Mailset answers it. */
final class SenderCreated implements \JsonSerializable
{
    public function __construct(
        public readonly string $address,
        /** The subdomain Mailset added to the Google org first, when it had to. */
        public readonly ?string $domainAdded,
        /**
         * `none`: no photo was given. `failed`: the user exists, and the photo
         * didn’t go.
         */
        public readonly SenderCreatedPhoto|string $photo,
        public readonly ?string $photoProblem,
        public readonly string $licence,
        public readonly string $visibility,
        public readonly string $guide,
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
            address: Wire::string($data['address'] ?? null),
            domainAdded: isset($data['domainAdded']) ? Wire::string($data['domainAdded']) : null,
            photo: Wire::enum(SenderCreatedPhoto::class, $data['photo'] ?? null),
            photoProblem: isset($data['photoProblem']) ? Wire::string($data['photoProblem']) : null,
            licence: Wire::string($data['licence'] ?? null),
            visibility: Wire::string($data['visibility'] ?? null),
            guide: Wire::string($data['guide'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'address' => $this->address,
            'domainAdded' => $this->domainAdded,
            'photo' => $this->photo,
            'photoProblem' => $this->photoProblem,
            'licence' => $this->licence,
            'visibility' => $this->visibility,
            'guide' => $this->guide,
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
