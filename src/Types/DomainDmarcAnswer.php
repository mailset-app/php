<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** DomainDmarcAnswer, as Mailset answers it. */
final class DomainDmarcAnswer implements \JsonSerializable
{
    public function __construct(
        public readonly string $name,
        /**
         * The DMARC record as last checked: what’s published, and what to
         * publish instead.
         */
        public readonly ?DnsRecord $record,
        public readonly Dmarc $dmarc,
        public readonly ?DmarcPolicyChange $change = null,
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
            record: isset($data['record']) ? DnsRecord::fromArray(Wire::object($data['record'])) : null,
            dmarc: Dmarc::fromArray(Wire::object($data['dmarc'] ?? null)),
            change: isset($data['change']) ? DmarcPolicyChange::fromArray(Wire::object($data['change'])) : null,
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
            'record' => $this->record,
            'dmarc' => $this->dmarc,
        ];
        if ($this->change !== null) {
            $out['change'] = $this->change;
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
