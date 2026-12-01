<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** BrandLogoLogo, as Mailset answers it. */
final class BrandLogoLogo implements \JsonSerializable
{
    public function __construct(
        /** Where receivers fetch the logo from. */
        public readonly string $url,
        public readonly string $title,
        public readonly int $bytes,
        public readonly int $setAt,
        /**
         * What the conversion noticed and couldn’t fix for you: a transparent
         * background.
         *
         * @var list<string>
         */
        public readonly array $notes,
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
            title: Wire::string($data['title'] ?? null),
            bytes: Wire::int($data['bytes'] ?? null),
            setAt: Wire::int($data['setAt'] ?? null),
            notes: Wire::list($data['notes'] ?? null, Wire::string(...)),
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
            'title' => $this->title,
            'bytes' => $this->bytes,
            'setAt' => $this->setAt,
            'notes' => $this->notes,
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
