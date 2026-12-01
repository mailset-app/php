<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** SendingDomain, as Mailset answers it. */
final class SendingDomain implements \JsonSerializable
{
    public function __construct(
        /** The sending domain. */
        public readonly string $domain,
        /** Where its links and opens go. Null: its mail is never tracked. */
        public readonly ?string $trackingDomain,
        /**
         * `pending`: not ready yet. `ready`: it can send. `failing`: it was
         * ready and a check stopped passing. `paused`: its brake stopped its
         * mail.
         */
        public readonly SendingDomainState|string $state,
        /** What the last check found. */
        public readonly SendingDomainChecks $checks,
        /**
         * The DNS records it needs, and whether each is in place.
         *
         * @var list<SendingDomainRecord>
         */
        public readonly array $records,
        /** Why its brake stopped its mail. Null while it may send. */
        public readonly ?string $paused,
        /**
         * The hook every message to the domain goes to (`sending domains
         * route`). Null without one.
         */
        public readonly ?string $route,
        /** When it was added, in ms since the epoch. */
        public readonly int $createdAt,
        /**
         * One-click setup (Domain Connect): links to the DNS host’s own page
         * that add the records still missing, where the host has Mailset’s
         * templates. Only on `add` and `check`. Open one in a browser to
         * approve it there.
         *
         * @var list<DomainConnectLink>|null
         */
        public readonly ?array $connect = null,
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
            domain: Wire::string($data['domain'] ?? null),
            trackingDomain: isset($data['trackingDomain']) ? Wire::string($data['trackingDomain']) : null,
            state: Wire::enum(SendingDomainState::class, $data['state'] ?? null),
            checks: SendingDomainChecks::fromArray(Wire::object($data['checks'] ?? null)),
            records: Wire::list($data['records'] ?? null, static fn (mixed $value) => SendingDomainRecord::fromArray(Wire::object($value))),
            paused: isset($data['paused']) ? Wire::string($data['paused']) : null,
            route: isset($data['route']) ? Wire::string($data['route']) : null,
            createdAt: Wire::int($data['createdAt'] ?? null),
            connect: isset($data['connect']) ? Wire::list($data['connect'], static fn (mixed $value) => DomainConnectLink::fromArray(Wire::object($value))) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'domain' => $this->domain,
            'trackingDomain' => $this->trackingDomain,
            'state' => $this->state,
            'checks' => $this->checks,
            'records' => $this->records,
            'paused' => $this->paused,
            'route' => $this->route,
            'createdAt' => $this->createdAt,
        ];
        if ($this->connect !== null) {
            $out['connect'] = $this->connect;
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
