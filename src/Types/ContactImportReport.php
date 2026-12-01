<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** ContactImportReport, as Mailset answers it. */
final class ContactImportReport implements \JsonSerializable
{
    public function __construct(
        public readonly ContactImportReportFormat|string $format,
        /** Rows or cards found in the file. */
        public readonly int $read,
        public readonly int $added,
        /** Already saved: anything new in the file was added to them. */
        public readonly int $merged,
        /** Already saved, with nothing new to add. */
        public readonly int $unchanged,
        /**
         * Rows or cards left out, and why. Up to 200 are listed;
         * `skippedTotal` counts them all.
         *
         * @var list<ImportSkip>
         */
        public readonly array $skipped,
        public readonly int $skippedTotal,
        public readonly ContactImportReportPhotos $photos,
        /**
         * Columns or properties with data that Mailset has no field for.
         *
         * @var list<string>
         */
        public readonly array $ignored,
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
            format: Wire::enum(ContactImportReportFormat::class, $data['format'] ?? null),
            read: Wire::int($data['read'] ?? null),
            added: Wire::int($data['added'] ?? null),
            merged: Wire::int($data['merged'] ?? null),
            unchanged: Wire::int($data['unchanged'] ?? null),
            skipped: Wire::list($data['skipped'] ?? null, static fn (mixed $value) => ImportSkip::fromArray(Wire::object($value))),
            skippedTotal: Wire::int($data['skippedTotal'] ?? null),
            photos: ContactImportReportPhotos::fromArray(Wire::object($data['photos'] ?? null)),
            ignored: Wire::list($data['ignored'] ?? null, Wire::string(...)),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'format' => $this->format,
            'read' => $this->read,
            'added' => $this->added,
            'merged' => $this->merged,
            'unchanged' => $this->unchanged,
            'skipped' => $this->skipped,
            'skippedTotal' => $this->skippedTotal,
            'photos' => $this->photos,
            'ignored' => $this->ignored,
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
