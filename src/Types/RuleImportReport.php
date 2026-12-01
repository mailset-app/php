<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** RuleImportReport, as Mailset answers it. */
final class RuleImportReport implements \JsonSerializable
{
    public function __construct(
        public readonly int $imported,
        public readonly int $skipped,
        /**
         * @var list<RuleImportItem>
         */
        public readonly array $items,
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
            imported: Wire::int($data['imported'] ?? null),
            skipped: Wire::int($data['skipped'] ?? null),
            items: Wire::list($data['items'] ?? null, static fn (mixed $value) => RuleImportItem::fromArray(Wire::object($value))),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'imported' => $this->imported,
            'skipped' => $this->skipped,
            'items' => $this->items,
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
