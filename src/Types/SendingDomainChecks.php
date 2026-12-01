<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** What the last check found. */
final class SendingDomainChecks implements \JsonSerializable
{
    public function __construct(
        /** Its DKIM records are in place. */
        public readonly bool $dkim,
        /** Its bounce record is in place. */
        public readonly bool $bounce,
        /**
         * The tracking domain points at Mailset. False with no tracking
         * domain.
         */
        public readonly bool $tracking,
        /**
         * The tracking domain’s certificate is issued. False with no tracking
         * domain.
         */
        public readonly bool $trackingTls,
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
            dkim: Wire::bool($data['dkim'] ?? null),
            bounce: Wire::bool($data['bounce'] ?? null),
            tracking: Wire::bool($data['tracking'] ?? null),
            trackingTls: Wire::bool($data['trackingTls'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'dkim' => $this->dkim,
            'bounce' => $this->bounce,
            'tracking' => $this->tracking,
            'trackingTls' => $this->trackingTls,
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
