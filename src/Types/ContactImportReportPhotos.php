<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** ContactImportReportPhotos, as Mailset answers it. */
final class ContactImportReportPhotos implements \JsonSerializable
{
    public function __construct(
        /** Every photo kept, inline or fetched. */
        public readonly int $added,
        /** Inline photos refused for their type or size. */
        public readonly int $refused,
        /** Links anywhere but Google’s photo hosts: Mailset doesn’t fetch them. */
        public readonly int $remote,
        /**
         * Links on Google’s photo hosts, fetched and kept. Counted in `added`
         * too.
         */
        public readonly int $fetched,
        /** Links on Google’s photo hosts that gave no usable photo. */
        public readonly int $failed,
        /**
         * Links on Google’s photo hosts this import had no room or time for.
         * Importing the file again fetches them.
         */
        public readonly int $remaining,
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
            added: Wire::int($data['added'] ?? null),
            refused: Wire::int($data['refused'] ?? null),
            remote: Wire::int($data['remote'] ?? null),
            fetched: Wire::int($data['fetched'] ?? null),
            failed: Wire::int($data['failed'] ?? null),
            remaining: Wire::int($data['remaining'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'added' => $this->added,
            'refused' => $this->refused,
            'remote' => $this->remote,
            'fetched' => $this->fetched,
            'failed' => $this->failed,
            'remaining' => $this->remaining,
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
