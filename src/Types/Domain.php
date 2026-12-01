<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Domain, as Mailset answers it. */
final class Domain implements \JsonSerializable
{
    public function __construct(
        /** The domain’s id. */
        public readonly string $id,
        /** The domain’s name. */
        public readonly string $name,
        /**
         * `mail`: Mailset sends and receives for it. `sending`: Mailset only
         * sends. `parked`: no mail to or from it.
         */
        public readonly DomainKind|string $kind,
        /**
         * `pending`: not receiving yet. `receiving`: its mailboxes work.
         * `ready`: sending works too. `parked`: a parked domain’s records are
         * right.
         */
        public readonly DomainStatus|string $status,
        /** Whether it can send: `pending`, `ready` or `blocked`. */
        public readonly SendingState|string $sending,
        /**
         * The DNS records it needs, and whether each is in place.
         *
         * @var list<DnsRecord>
         */
        public readonly array $records,
        /** Its MTA-STS policy and TLS reports. Null on a parked domain. */
        public readonly ?Sts $sts,
        /**
         * When its records were last checked, in ms since the epoch. Null:
         * never.
         */
        public readonly ?int $checkedAt,
        /** When it was added, in ms since the epoch. */
        public readonly int $createdAt,
        /** Which provider sends for it. Null on a parked domain. */
        public readonly ?string $provider = null,
        /** Its DMARC record and reports. Null on a parked domain. */
        public readonly ?Dmarc $dmarc = null,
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
            id: Wire::string($data['id'] ?? null),
            name: Wire::string($data['name'] ?? null),
            kind: Wire::enum(DomainKind::class, $data['kind'] ?? null),
            status: Wire::enum(DomainStatus::class, $data['status'] ?? null),
            sending: Wire::enum(SendingState::class, $data['sending'] ?? null),
            records: Wire::list($data['records'] ?? null, static fn (mixed $value) => DnsRecord::fromArray(Wire::object($value))),
            sts: isset($data['sts']) ? Sts::fromArray(Wire::object($data['sts'])) : null,
            checkedAt: isset($data['checkedAt']) ? Wire::int($data['checkedAt']) : null,
            createdAt: Wire::int($data['createdAt'] ?? null),
            provider: isset($data['provider']) ? Wire::string($data['provider']) : null,
            dmarc: isset($data['dmarc']) ? Dmarc::fromArray(Wire::object($data['dmarc'])) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'id' => $this->id,
            'name' => $this->name,
            'kind' => $this->kind,
            'status' => $this->status,
            'sending' => $this->sending,
            'records' => $this->records,
            'sts' => $this->sts,
            'checkedAt' => $this->checkedAt,
            'createdAt' => $this->createdAt,
        ];
        if ($this->provider !== null) {
            $out['provider'] = $this->provider;
        }
        if ($this->dmarc !== null) {
            $out['dmarc'] = $this->dmarc;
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
