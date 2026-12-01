<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** MessageAuth, as Mailset answers it. */
final class MessageAuth implements \JsonSerializable
{
    public function __construct(
        /** It arrived over an encrypted connection. */
        public readonly bool $tls,
        /** SPF passed. */
        public readonly bool $spf,
        /** DKIM passed. */
        public readonly bool $dkim,
        /** DMARC passed. */
        public readonly bool $dmarc,
        /**
         * The sender’s domain says this From is not theirs: DMARC ran and
         * failed.
         */
        public readonly ?bool $forged = null,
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
            tls: Wire::bool($data['tls'] ?? null),
            spf: Wire::bool($data['spf'] ?? null),
            dkim: Wire::bool($data['dkim'] ?? null),
            dmarc: Wire::bool($data['dmarc'] ?? null),
            forged: isset($data['forged']) ? Wire::bool($data['forged']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'tls' => $this->tls,
            'spf' => $this->spf,
            'dkim' => $this->dkim,
            'dmarc' => $this->dmarc,
        ];
        if ($this->forged !== null) {
            $out['forged'] = $this->forged;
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
