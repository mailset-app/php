<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** GmailDay, as Mailset answers it. */
final class GmailDay implements \JsonSerializable
{
    public function __construct(
        /** `2026-11-19`, Gmail’s own day. */
        public readonly string $date,
        public readonly ?float $spamRate,
        public readonly ?float $dkim,
        public readonly ?float $spf,
        public readonly ?float $dmarc,
        public readonly ?float $deliveryErrors,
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
            date: Wire::string($data['date'] ?? null),
            spamRate: isset($data['spamRate']) ? Wire::float($data['spamRate']) : null,
            dkim: isset($data['dkim']) ? Wire::float($data['dkim']) : null,
            spf: isset($data['spf']) ? Wire::float($data['spf']) : null,
            dmarc: isset($data['dmarc']) ? Wire::float($data['dmarc']) : null,
            deliveryErrors: isset($data['deliveryErrors']) ? Wire::float($data['deliveryErrors']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'date' => $this->date,
            'spamRate' => $this->spamRate,
            'dkim' => $this->dkim,
            'spf' => $this->spf,
            'dmarc' => $this->dmarc,
            'deliveryErrors' => $this->deliveryErrors,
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
