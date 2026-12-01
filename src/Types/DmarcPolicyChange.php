<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** DmarcPolicyChange, as Mailset answers it. */
final class DmarcPolicyChange implements \JsonSerializable
{
    public function __construct(
        public readonly DmarcPolicy|string $policy,
        /** `_dmarc.<domain>`. */
        public readonly string $host,
        /** The DMARC records published before, joined with ` | `. Null: none. */
        public readonly ?string $before,
        /**
         * The one record now, or the one to publish in place of every DMARC
         * record there.
         */
        public readonly string $record,
        /** False when the record already said this. */
        public readonly bool $changed,
        /** Mailset wrote it to the zone itself. */
        public readonly bool $written,
        /** The zone’s own nameservers answer it, and only it. */
        public readonly bool $live,
        /** Raised with --anyway, before reports showed it safe. */
        public readonly bool $unchecked,
        /** Mailset can write this zone. */
        public readonly bool $writable,
        public readonly ?string $dnsHost,
        public readonly ?string $dnsPage,
        /** Why Mailset couldn’t write it just now. */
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
            policy: Wire::enum(DmarcPolicy::class, $data['policy'] ?? null),
            host: Wire::string($data['host'] ?? null),
            before: isset($data['before']) ? Wire::string($data['before']) : null,
            record: Wire::string($data['record'] ?? null),
            changed: Wire::bool($data['changed'] ?? null),
            written: Wire::bool($data['written'] ?? null),
            live: Wire::bool($data['live'] ?? null),
            unchecked: Wire::bool($data['unchecked'] ?? null),
            writable: Wire::bool($data['writable'] ?? null),
            dnsHost: isset($data['dnsHost']) ? Wire::string($data['dnsHost']) : null,
            dnsPage: isset($data['dnsPage']) ? Wire::string($data['dnsPage']) : null,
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
            'policy' => $this->policy,
            'host' => $this->host,
            'before' => $this->before,
            'record' => $this->record,
            'changed' => $this->changed,
            'written' => $this->written,
            'live' => $this->live,
            'unchecked' => $this->unchecked,
            'writable' => $this->writable,
            'dnsHost' => $this->dnsHost,
            'dnsPage' => $this->dnsPage,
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
