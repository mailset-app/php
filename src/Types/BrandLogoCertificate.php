<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** BrandLogoCertificate, as Mailset answers it. */
final class BrandLogoCertificate implements \JsonSerializable
{
    public function __construct(
        public readonly string $url,
        /**
         * It was added for an earlier logo, and a certificate covers one logo
         * only.
         */
        public readonly bool $stale,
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
            url: Wire::string($data['url'] ?? null),
            stale: Wire::bool($data['stale'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'url' => $this->url,
            'stale' => $this->stale,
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
