<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** MailboxesDeleteResult, as Mailset answers it. */
final class MailboxesDeleteResult implements \JsonSerializable
{
    public function __construct(
        /** Always true: the mailbox is gone. Always true. */
        public readonly bool $deleted,
        /** How many stored files went with it. */
        public readonly int $objects,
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
            deleted: Wire::bool($data['deleted'] ?? null),
            objects: Wire::int($data['objects'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'deleted' => $this->deleted,
            'objects' => $this->objects,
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
