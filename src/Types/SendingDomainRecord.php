<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** SendingDomainRecord, as Mailset answers it. */
final class SendingDomainRecord implements \JsonSerializable
{
    public function __construct(
        /**
         * What the record is for: `dkim` and `dkim2` sign its mail, `bounce`
         * takes its bounces, `tracking` points the tracking domain at Mailset,
         * `mx` takes mail for its aliases or route.
         */
        public readonly SendingRecordPurpose|string $purpose,
        /** The record’s type. */
        public readonly SendingDomainRecordType|string $type,
        /** The record’s name, in full. */
        public readonly string $host,
        /** What the record has to hold. */
        public readonly string $value,
        /** Whether DNS answered with it at the last check. */
        public readonly bool $ok,
        /** The MX’s priority. No other record has one. */
        public readonly ?int $priority = null,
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
            purpose: Wire::enum(SendingRecordPurpose::class, $data['purpose'] ?? null),
            type: Wire::enum(SendingDomainRecordType::class, $data['type'] ?? null),
            host: Wire::string($data['host'] ?? null),
            value: Wire::string($data['value'] ?? null),
            ok: Wire::bool($data['ok'] ?? null),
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
            'purpose' => $this->purpose,
            'type' => $this->type,
            'host' => $this->host,
            'value' => $this->value,
            'ok' => $this->ok,
        ];
        if ($this->priority !== null) {
            $out['priority'] = $this->priority;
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
