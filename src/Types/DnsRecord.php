<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** DnsRecord, as Mailset answers it. */
final class DnsRecord implements \JsonSerializable
{
    public function __construct(
        /**
         * What the record is for: `mx`, `spf`, `dkim`, `dmarc`, `bounce` and
         * the like.
         */
        public readonly RecordPurpose|string $purpose,
        /** The record’s type: MX, TXT or CNAME. */
        public readonly RecordType|string $type,
        /** The record’s name, in full. */
        public readonly string $host,
        /** What the record has to hold. */
        public readonly string $value,
        /** An MX’s priority. Null on any other record. */
        public readonly ?int $priority,
        /**
         * `ok`: DNS answers with it. `missing`: nothing is there. `wrong`:
         * something else is.
         */
        public readonly RecordState|string $state,
        /**
         * What DNS answered instead, when it isn’t what the record should
         * hold.
         */
        public readonly ?string $found,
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
            purpose: Wire::enum(RecordPurpose::class, $data['purpose'] ?? null),
            type: Wire::enum(RecordType::class, $data['type'] ?? null),
            host: Wire::string($data['host'] ?? null),
            value: Wire::string($data['value'] ?? null),
            priority: isset($data['priority']) ? Wire::int($data['priority']) : null,
            state: Wire::enum(RecordState::class, $data['state'] ?? null),
            found: isset($data['found']) ? Wire::string($data['found']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'purpose' => $this->purpose,
            'type' => $this->type,
            'host' => $this->host,
            'value' => $this->value,
            'priority' => $this->priority,
            'state' => $this->state,
            'found' => $this->found,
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
