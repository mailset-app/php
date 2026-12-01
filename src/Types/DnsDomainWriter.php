<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** DnsDomainWriter, as Mailset answers it. */
final class DnsDomainWriter implements \JsonSerializable
{
    public function __construct(
        public readonly string $name,
        /** The zone the domain is in, when its nameservers answer. */
        public readonly ?string $zone,
        public readonly DnsDomainWriterWriter|string $writer,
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
            name: Wire::string($data['name'] ?? null),
            zone: isset($data['zone']) ? Wire::string($data['zone']) : null,
            writer: Wire::enum(DnsDomainWriterWriter::class, $data['writer'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'name' => $this->name,
            'zone' => $this->zone,
            'writer' => $this->writer,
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
