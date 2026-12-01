<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Verification, as Mailset answers it. */
final class Verification implements \JsonSerializable
{
    public function __construct(
        /** The org’s domain the record is for. */
        public readonly string $name,
        /** Where it goes: the domain itself or a name under it. */
        public readonly string $host,
        /**
         * The host as a DNS host’s form asks for it: `@` for the domain
         * itself.
         */
        public readonly string $relative,
        /** Always "TXT". */
        public readonly string $type,
        public readonly string $value,
        /**
         * The value as DNS holds it, in 255-character strings.
         *
         * @var list<string>
         */
        public readonly array $strings,
        /** `live`: the zone’s own nameservers answer it. `missing`: not yet. */
        public readonly VerificationState|string $state,
        /** It was there before, so nothing changed. */
        public readonly bool $already,
        /** Mailset wrote it to the zone just now. */
        public readonly bool $written,
        /** Mailset writes this zone itself. */
        public readonly bool $writable,
        public readonly ?string $dnsHost,
        public readonly ?string $dnsPage,
        /** Why Mailset couldn’t write or check it just now. */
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
            host: Wire::string($data['host'] ?? null),
            relative: Wire::string($data['relative'] ?? null),
            type: Wire::string($data['type'] ?? null),
            value: Wire::string($data['value'] ?? null),
            strings: Wire::list($data['strings'] ?? null, Wire::string(...)),
            state: Wire::enum(VerificationState::class, $data['state'] ?? null),
            already: Wire::bool($data['already'] ?? null),
            written: Wire::bool($data['written'] ?? null),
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
            'name' => $this->name,
            'host' => $this->host,
            'relative' => $this->relative,
            'type' => $this->type,
            'value' => $this->value,
            'strings' => $this->strings,
            'state' => $this->state,
            'already' => $this->already,
            'written' => $this->written,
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
