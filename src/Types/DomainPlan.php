<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** DomainPlan, as Mailset answers it. */
final class DomainPlan implements \JsonSerializable
{
    public function __construct(
        public readonly string $name,
        public readonly string $zone,
        public readonly ?string $dnsHost,
        /** The host’s own page for this zone’s records, when it has one. */
        public readonly ?string $dnsPage,
        /** Mailset can write to this DNS host itself. */
        public readonly bool $writable,
        /**
         * The records that can be named now. The DKIM and bounce records come
         * once the domain is added.
         *
         * @var list<PlanChange>
         */
        public readonly array $changes,
        /**
         * @var list<string>
         */
        public readonly array $warnings,
        /** Records old providers left, on `domains plan`. */
        public readonly ?PlanLeftovers $leftovers = null,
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
            name: Wire::string($data['name'] ?? null),
            zone: Wire::string($data['zone'] ?? null),
            dnsHost: isset($data['dnsHost']) ? Wire::string($data['dnsHost']) : null,
            dnsPage: isset($data['dnsPage']) ? Wire::string($data['dnsPage']) : null,
            writable: Wire::bool($data['writable'] ?? null),
            changes: Wire::list($data['changes'] ?? null, static fn (mixed $value) => PlanChange::fromArray(Wire::object($value))),
            warnings: Wire::list($data['warnings'] ?? null, Wire::string(...)),
            leftovers: isset($data['leftovers']) ? PlanLeftovers::fromArray(Wire::object($data['leftovers'])) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'name' => $this->name,
            'zone' => $this->zone,
            'dnsHost' => $this->dnsHost,
            'dnsPage' => $this->dnsPage,
            'writable' => $this->writable,
            'changes' => $this->changes,
            'warnings' => $this->warnings,
        ];
        if ($this->leftovers !== null) {
            $out['leftovers'] = $this->leftovers;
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
