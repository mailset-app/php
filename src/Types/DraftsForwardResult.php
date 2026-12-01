<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** DraftsForwardResult, as Mailset answers it. */
final class DraftsForwardResult implements \JsonSerializable
{
    public function __construct(
        /**
         * The files now on the draft from that message.
         *
         * @var list<DraftFile>
         */
        public readonly array $files,
        /** How many didn’t fit, or can’t be sent on. */
        public readonly int $skipped,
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
            files: Wire::list($data['files'] ?? null, static fn (mixed $value) => DraftFile::fromArray(Wire::object($value))),
            skipped: Wire::int($data['skipped'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'files' => $this->files,
            'skipped' => $this->skipped,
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
