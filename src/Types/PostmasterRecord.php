<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** PostmasterRecord, as Mailset answers it. */
final class PostmasterRecord implements \JsonSerializable
{
    public function __construct(
        /** The domain itself: Postmaster Tools verifies the apex. */
        public readonly string $host,
        /** Always "TXT". */
        public readonly string $type,
        public readonly ?string $value,
        public readonly PostmasterRecordState|string $state,
        /** Mailset writes it to the DNS host itself. */
        public readonly bool $writable,
        /** Who hosts the zone, when Mailset can tell: "Cloudflare". */
        public readonly ?string $dnsHost,
        /** The host’s own page for this zone’s records. */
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
            type: Wire::string($data['type'] ?? null),
            value: isset($data['value']) ? Wire::string($data['value']) : null,
            state: Wire::enum(PostmasterRecordState::class, $data['state'] ?? null),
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
            'type' => $this->type,
            'value' => $this->value,
            'state' => $this->state,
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
