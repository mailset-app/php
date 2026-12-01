<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Group, as Mailset answers it. */
final class Group implements \JsonSerializable
{
    public function __construct(
        public readonly string $id,
        public readonly string $address,
        public readonly string $name,
        public readonly GroupSender|string $senders,
        /**
         * Mailboxes and other groups, by address.
         *
         * @var list<string>
         */
        public readonly array $members,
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
            address: Wire::string($data['address'] ?? null),
            name: Wire::string($data['name'] ?? null),
            senders: Wire::enum(GroupSender::class, $data['senders'] ?? null),
            members: Wire::list($data['members'] ?? null, Wire::string(...)),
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
            'address' => $this->address,
            'name' => $this->name,
            'senders' => $this->senders,
            'members' => $this->members,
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
