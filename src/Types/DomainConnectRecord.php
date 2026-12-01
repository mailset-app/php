<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** DomainConnectRecord, as Mailset answers it. */
final class DomainConnectRecord implements \JsonSerializable
{
    public function __construct(
        /** The record’s type: CNAME, TXT or MX. */
        public readonly string $type,
        /** The record’s name, in full. */
        public readonly string $host,
        /** What the record holds. */
        public readonly string $value,
        /** An MX’s priority. Null on any other record. */
        public readonly ?int $priority,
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
            type: Wire::string($data['type'] ?? null),
            host: Wire::string($data['host'] ?? null),
            value: Wire::string($data['value'] ?? null),
            priority: isset($data['priority']) ? Wire::int($data['priority']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'type' => $this->type,
            'host' => $this->host,
            'value' => $this->value,
            'priority' => $this->priority,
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
