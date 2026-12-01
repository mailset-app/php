<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** ThreadEvent, as Mailset answers it. */
final class ThreadEvent implements \JsonSerializable
{
    public function __construct(
        /** The event’s id. */
        public readonly string $id,
        /** Who did it, or null when they are gone. */
        public readonly ?PersonRef $actor,
        /** Who owns the conversation now. Null when it was unassigned. */
        public readonly ?PersonRef $assignee,
        /** When it happened, in milliseconds since 1970. */
        public readonly int $at,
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
            id: Wire::string($data['id'] ?? null),
            actor: isset($data['actor']) ? PersonRef::fromArray(Wire::object($data['actor'])) : null,
            assignee: isset($data['assignee']) ? PersonRef::fromArray(Wire::object($data['assignee'])) : null,
            at: Wire::int($data['at'] ?? null),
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
            'actor' => $this->actor,
            'assignee' => $this->assignee,
            'at' => $this->at,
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
