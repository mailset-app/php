<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** DnsConnection, as Mailset answers it. */
final class DnsConnection implements \JsonSerializable
{
    public function __construct(
        public readonly DnsConnectionProvider|string $provider,
        /**
         * `broken`: Cloudflare refused the grant, so records go in by hand
         * until it’s connected again.
         */
        public readonly DnsConnectionState|string $state,
        /** Why it broke, or what last went wrong with it. */
        public readonly ?string $problem,
        /** Who connected it. */
        public readonly ?string $connectedBy,
        public readonly int $connectedAt,
        /** When Mailset last renewed its access. Null: never needed to. */
        public readonly ?int $refreshedAt,
        /** When the access token runs out. Null: Cloudflare didn’t say. */
        public readonly ?int $expiresAt,
        /**
         * @var list<string>
         */
        public readonly array $scopes,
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
            provider: Wire::enum(DnsConnectionProvider::class, $data['provider'] ?? null),
            state: Wire::enum(DnsConnectionState::class, $data['state'] ?? null),
            problem: isset($data['problem']) ? Wire::string($data['problem']) : null,
            connectedBy: isset($data['connectedBy']) ? Wire::string($data['connectedBy']) : null,
            connectedAt: Wire::int($data['connectedAt'] ?? null),
            refreshedAt: isset($data['refreshedAt']) ? Wire::int($data['refreshedAt']) : null,
            expiresAt: isset($data['expiresAt']) ? Wire::int($data['expiresAt']) : null,
            scopes: Wire::list($data['scopes'] ?? null, Wire::string(...)),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'provider' => $this->provider,
            'state' => $this->state,
            'problem' => $this->problem,
            'connectedBy' => $this->connectedBy,
            'connectedAt' => $this->connectedAt,
            'refreshedAt' => $this->refreshedAt,
            'expiresAt' => $this->expiresAt,
            'scopes' => $this->scopes,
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
