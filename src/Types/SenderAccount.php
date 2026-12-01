<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** SenderAccount, as Mailset answers it. */
final class SenderAccount implements \JsonSerializable
{
    public function __construct(
        public readonly string $address,
        /**
         * @var list<SenderAccountUse|string>
         */
        public readonly array $uses,
        public readonly SenderAccountGoogle|string $google,
        public readonly ?string $aliasOf,
        /** Null when there’s no user to have one. */
        public readonly ?bool $photo,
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
            uses: Wire::list($data['uses'] ?? null, static fn (mixed $value) => Wire::enum(SenderAccountUse::class, $value)),
            google: Wire::enum(SenderAccountGoogle::class, $data['google'] ?? null),
            aliasOf: isset($data['aliasOf']) ? Wire::string($data['aliasOf']) : null,
            photo: isset($data['photo']) ? Wire::bool($data['photo']) : null,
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
            'uses' => $this->uses,
            'google' => $this->google,
            'aliasOf' => $this->aliasOf,
            'photo' => $this->photo,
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
