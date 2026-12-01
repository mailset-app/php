<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** MailboxDeletionPlan, as Mailset answers it. */
final class MailboxDeletionPlan implements \JsonSerializable
{
    public function __construct(
        public readonly string $address,
        public readonly MailboxKind|string $kind,
        /**
         * @var list<string>
         */
        public readonly array $people,
        public readonly int $conversations,
        public readonly int $messages,
        public readonly int $attachments,
        public readonly int $drafts,
        public readonly int $scheduled,
        /**
         * @var list<string>
         */
        public readonly array $aliases,
        /**
         * @var list<string>
         */
        public readonly array $groups,
        /** Stored files that go with it. */
        public readonly int $objects,
        public readonly int $bytes,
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
            address: Wire::string($data['address'] ?? null),
            kind: Wire::enum(MailboxKind::class, $data['kind'] ?? null),
            people: Wire::list($data['people'] ?? null, Wire::string(...)),
            conversations: Wire::int($data['conversations'] ?? null),
            messages: Wire::int($data['messages'] ?? null),
            attachments: Wire::int($data['attachments'] ?? null),
            drafts: Wire::int($data['drafts'] ?? null),
            scheduled: Wire::int($data['scheduled'] ?? null),
            aliases: Wire::list($data['aliases'] ?? null, Wire::string(...)),
            groups: Wire::list($data['groups'] ?? null, Wire::string(...)),
            objects: Wire::int($data['objects'] ?? null),
            bytes: Wire::int($data['bytes'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'address' => $this->address,
            'kind' => $this->kind,
            'people' => $this->people,
            'conversations' => $this->conversations,
            'messages' => $this->messages,
            'attachments' => $this->attachments,
            'drafts' => $this->drafts,
            'scheduled' => $this->scheduled,
            'aliases' => $this->aliases,
            'groups' => $this->groups,
            'objects' => $this->objects,
            'bytes' => $this->bytes,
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
