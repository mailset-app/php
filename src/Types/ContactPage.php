<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** ContactPage, as Mailset answers it. */
final class ContactPage implements \JsonSerializable
{
    public function __construct(
        /**
         * @var list<ContactRow>
         */
        public readonly array $contacts,
        /** Pass as `after` for the next page. Null at the end. */
        public readonly ?string $next,
        public readonly int $total,
        /** Rises with every change to the address book. */
        public readonly int $revision,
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
            contacts: Wire::list($data['contacts'] ?? null, static fn (mixed $value) => ContactRow::fromArray(Wire::object($value))),
            next: isset($data['next']) ? Wire::string($data['next']) : null,
            total: Wire::int($data['total'] ?? null),
            revision: Wire::int($data['revision'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'contacts' => $this->contacts,
            'next' => $this->next,
            'total' => $this->total,
            'revision' => $this->revision,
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
