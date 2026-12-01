<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** DnsDisconnectResult, as Mailset answers it. */
final class DnsDisconnectResult implements \JsonSerializable
{
    public function __construct(
        /** Always true. */
        public readonly bool $disconnected,
        /**
         * Cloudflare was told. False: Cloudflare connect isn’t set up here, so
         * end it there too.
         */
        public readonly bool $revoked,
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
            disconnected: Wire::bool($data['disconnected'] ?? null),
            revoked: Wire::bool($data['revoked'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'disconnected' => $this->disconnected,
            'revoked' => $this->revoked,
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
