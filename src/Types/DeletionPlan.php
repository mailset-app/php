<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** DeletionPlan, as Mailset answers it. */
final class DeletionPlan implements \JsonSerializable
{
    public function __construct(
        /** Null: nothing is scheduled. */
        public readonly ?int $scheduledFor,
        public readonly int $graceDays,
        /**
         * Each one has to be sorted out first.
         *
         * @var list<string>
         */
        public readonly array $blockers,
        public readonly DeletionPlanRemoves $removes,
        /**
         * Mailboxes only you can open, in orgs that carry on: they go to an
         * owner first.
         *
         * @var list<DeletionPlanHandsOverItem>
         */
        public readonly array $handsOver,
        public readonly DeletionPlanStays $stays,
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
            scheduledFor: isset($data['scheduledFor']) ? Wire::int($data['scheduledFor']) : null,
            graceDays: Wire::int($data['graceDays'] ?? null),
            blockers: Wire::list($data['blockers'] ?? null, Wire::string(...)),
            removes: DeletionPlanRemoves::fromArray(Wire::object($data['removes'] ?? null)),
            handsOver: Wire::list($data['handsOver'] ?? null, static fn (mixed $value) => DeletionPlanHandsOverItem::fromArray(Wire::object($value))),
            stays: DeletionPlanStays::fromArray(Wire::object($data['stays'] ?? null)),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'scheduledFor' => $this->scheduledFor,
            'graceDays' => $this->graceDays,
            'blockers' => $this->blockers,
            'removes' => $this->removes,
            'handsOver' => $this->handsOver,
            'stays' => $this->stays,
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
