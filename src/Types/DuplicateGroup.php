<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** DuplicateGroup, as Mailset answers it. */
final class DuplicateGroup implements \JsonSerializable
{
    public function __construct(
        public readonly DuplicateGroupReason|string $reason,
        /**
         * @var list<ContactRow>
         */
        public readonly array $contacts,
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
            reason: Wire::enum(DuplicateGroupReason::class, $data['reason'] ?? null),
            contacts: Wire::list($data['contacts'] ?? null, static fn (mixed $value) => ContactRow::fromArray(Wire::object($value))),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'reason' => $this->reason,
            'contacts' => $this->contacts,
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
