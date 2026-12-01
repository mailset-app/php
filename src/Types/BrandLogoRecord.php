<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** BrandLogoRecord, as Mailset answers it. */
final class BrandLogoRecord implements \JsonSerializable
{
    public function __construct(
        public readonly string $host,
        /** The record to publish. Null without a logo. */
        public readonly ?string $value,
        public readonly BrandLogoRecordState|string $state,
        /** What DNS answers there instead, when it isn’t the record to publish. */
        public readonly ?string $found,
        public readonly bool $writable,
        public readonly ?string $dnsHost,
        public readonly ?string $dnsPage,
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
            host: Wire::string($data['host'] ?? null),
            value: isset($data['value']) ? Wire::string($data['value']) : null,
            state: Wire::enum(BrandLogoRecordState::class, $data['state'] ?? null),
            found: isset($data['found']) ? Wire::string($data['found']) : null,
            writable: Wire::bool($data['writable'] ?? null),
            dnsHost: isset($data['dnsHost']) ? Wire::string($data['dnsHost']) : null,
            dnsPage: isset($data['dnsPage']) ? Wire::string($data['dnsPage']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'host' => $this->host,
            'value' => $this->value,
            'state' => $this->state,
            'found' => $this->found,
            'writable' => $this->writable,
            'dnsHost' => $this->dnsHost,
            'dnsPage' => $this->dnsPage,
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
