<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** ChecklistRow, as Mailset answers it. */
final class ChecklistRow implements \JsonSerializable
{
    public function __construct(
        public readonly ChecklistRowId|string $id,
        public readonly string $title,
        public readonly ChecklistState|string $state,
        /** Where it stands, in a sentence or two. */
        public readonly string $detail,
        /**
         * What to run next: a `mailset` command, or `mailset guide <topic>`
         * for a step on another site. Null when nothing is left to do.
         */
        public readonly ?string $next,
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
            id: Wire::enum(ChecklistRowId::class, $data['id'] ?? null),
            title: Wire::string($data['title'] ?? null),
            state: Wire::enum(ChecklistState::class, $data['state'] ?? null),
            detail: Wire::string($data['detail'] ?? null),
            next: isset($data['next']) ? Wire::string($data['next']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'id' => $this->id,
            'title' => $this->title,
            'state' => $this->state,
            'detail' => $this->detail,
            'next' => $this->next,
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
