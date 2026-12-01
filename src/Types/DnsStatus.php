<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** DnsStatus, as Mailset answers it. */
final class DnsStatus implements \JsonSerializable
{
    public function __construct(
        /** Whether connecting Cloudflare is offered. */
        public readonly bool $available,
        public readonly ?DnsConnection $connection,
        /**
         * The Cloudflare accounts the grant reaches, by the zones it sees.
         *
         * @var list<DnsStatusAccount>
         */
        public readonly array $accounts,
        /**
         * The zones the grant sees, by name.
         *
         * @var list<string>
         */
        public readonly array $zones,
        /** The grant sees more zones than listed. */
        public readonly bool $moreZones,
        /**
         * Each of the org’s domains, and whose token writes its records.
         *
         * @var list<DnsDomainWriter>
         */
        public readonly array $domains,
        /** Why the zones couldn’t be read just now. */
        public readonly ?string $problem,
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
            available: Wire::bool($data['available'] ?? null),
            connection: isset($data['connection']) ? DnsConnection::fromArray(Wire::object($data['connection'])) : null,
            accounts: Wire::list($data['accounts'] ?? null, static fn (mixed $value) => DnsStatusAccount::fromArray(Wire::object($value))),
            zones: Wire::list($data['zones'] ?? null, Wire::string(...)),
            moreZones: Wire::bool($data['moreZones'] ?? null),
            domains: Wire::list($data['domains'] ?? null, static fn (mixed $value) => DnsDomainWriter::fromArray(Wire::object($value))),
            problem: isset($data['problem']) ? Wire::string($data['problem']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'available' => $this->available,
            'connection' => $this->connection,
            'accounts' => $this->accounts,
            'zones' => $this->zones,
            'moreZones' => $this->moreZones,
            'domains' => $this->domains,
            'problem' => $this->problem,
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
