<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** DomainChecklist, as Mailset answers it. */
final class DomainChecklist implements \JsonSerializable
{
    public function __construct(
        public readonly string $name,
        public readonly DomainKind|string $kind,
        public readonly DomainStatus|string $status,
        public readonly SendingState|string $sending,
        /**
         * When its records were last checked. The rows that read DNS read it
         * now.
         */
        public readonly ?int $checkedAt,
        /**
         * @var list<ChecklistRow>
         */
        public readonly array $rows,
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
            name: Wire::string($data['name'] ?? null),
            kind: Wire::enum(DomainKind::class, $data['kind'] ?? null),
            status: Wire::enum(DomainStatus::class, $data['status'] ?? null),
            sending: Wire::enum(SendingState::class, $data['sending'] ?? null),
            checkedAt: isset($data['checkedAt']) ? Wire::int($data['checkedAt']) : null,
            rows: Wire::list($data['rows'] ?? null, static fn (mixed $value) => ChecklistRow::fromArray(Wire::object($value))),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'name' => $this->name,
            'kind' => $this->kind,
            'status' => $this->status,
            'sending' => $this->sending,
            'checkedAt' => $this->checkedAt,
            'rows' => $this->rows,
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
