<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** PictureRef, as Mailset answers it. */
final class PictureRef implements \JsonSerializable
{
    public function __construct(
        /** A short-lived URL of the picture. */
        public readonly string $url,
        /** It is a site’s icon, drawn smaller on a neutral tile. */
        public readonly bool $icon,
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
            icon: Wire::bool($data['icon'] ?? null),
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
            'icon' => $this->icon,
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
