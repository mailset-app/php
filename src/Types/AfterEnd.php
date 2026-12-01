<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** AfterEnd, as Mailset answers it. */
final class AfterEnd implements \JsonSerializable
{
    public function __construct(
        public readonly int $since,
        /** From here new mail to the org’s addresses is refused. */
        public readonly int $mailStopsAt,
        public readonly bool $mailStopped,
        /**
         * From here the org’s mailboxes, with their mail and files, are
         * deleted.
         */
        public readonly int $deletesAt,
        /** When they were. Null: not yet. */
        public readonly ?int $deletedAt,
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
            since: Wire::int($data['since'] ?? null),
            mailStopsAt: Wire::int($data['mailStopsAt'] ?? null),
            mailStopped: Wire::bool($data['mailStopped'] ?? null),
            deletesAt: Wire::int($data['deletesAt'] ?? null),
            deletedAt: isset($data['deletedAt']) ? Wire::int($data['deletedAt']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'since' => $this->since,
            'mailStopsAt' => $this->mailStopsAt,
            'mailStopped' => $this->mailStopped,
            'deletesAt' => $this->deletesAt,
            'deletedAt' => $this->deletedAt,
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
