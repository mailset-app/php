<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** DmarcSource, as Mailset answers it. */
final class DmarcSource implements \JsonSerializable
{
    public function __construct(
        public readonly string $ip,
        public readonly int $messages,
        /** What receivers mostly did with it: none, quarantine or reject. */
        public readonly string $disposition,
        /**
         * DKIM’s and SPF’s own results, before alignment: `pass`, `fail`,
         * `none`.
         */
        public readonly string $dkim,
        public readonly string $spf,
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
            ip: Wire::string($data['ip'] ?? null),
            messages: Wire::int($data['messages'] ?? null),
            disposition: Wire::string($data['disposition'] ?? null),
            dkim: Wire::string($data['dkim'] ?? null),
            spf: Wire::string($data['spf'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'ip' => $this->ip,
            'messages' => $this->messages,
            'disposition' => $this->disposition,
            'dkim' => $this->dkim,
            'spf' => $this->spf,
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
