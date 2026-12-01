<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** DomainConnect, as Mailset answers it. */
final class DomainConnect implements \JsonSerializable
{
    public function __construct(
        public readonly string $name,
        /** The DNS host, as it names itself. Null when Mailset can’t tell. */
        public readonly ?string $dnsHost,
        /** Mailset writes this zone itself, so `domains apply` needs no link. */
        public readonly bool $writable,
        /**
         * @var list<DomainConnectLink>
         */
        public readonly array $links,
        /**
         * Records no link covers, to add by hand.
         *
         * @var list<DomainConnectRecord>
         */
        public readonly array $byHand,
        /**
         * Steps the links can’t take, in sentences.
         *
         * @var list<string>
         */
        public readonly array $notes,
        /**
         * Why there’s no link, in a sentence. Null when there is one, or
         * nothing is left to add.
         */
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
            name: Wire::string($data['name'] ?? null),
            dnsHost: isset($data['dnsHost']) ? Wire::string($data['dnsHost']) : null,
            writable: Wire::bool($data['writable'] ?? null),
            links: Wire::list($data['links'] ?? null, static fn (mixed $value) => DomainConnectLink::fromArray(Wire::object($value))),
            byHand: Wire::list($data['byHand'] ?? null, static fn (mixed $value) => DomainConnectRecord::fromArray(Wire::object($value))),
            notes: Wire::list($data['notes'] ?? null, Wire::string(...)),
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
            'name' => $this->name,
            'dnsHost' => $this->dnsHost,
            'writable' => $this->writable,
            'links' => $this->links,
            'byHand' => $this->byHand,
            'notes' => $this->notes,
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
