<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Mailbox, as Mailset answers it. */
final class Mailbox implements \JsonSerializable
{
    public function __construct(
        /** The mailbox’s id. */
        public readonly string $id,
        /** Its address. */
        public readonly string $address,
        /** `person` for one person’s mailbox, `shared` for a team’s. */
        public readonly MailboxKind|string $kind,
        /**
         * The addresses of the people who can open it.
         *
         * @var list<string>
         */
        public readonly array $members,
        /**
         * People who held it and are deactivated. They can’t open it, and
         * aren’t in `members`. When Mailset leaves it out (a server from
         * before it), it reads as [].
         *
         * @var list<string>
         */
        public readonly array $deactivated,
        /** Unread conversations in it. */
        public readonly int $unread,
        /** Conversations in its Junk. */
        public readonly int $junk,
        /** Conversations you have snoozed here. */
        public readonly int $snoozed,
        /** A short-lived URL of its picture, or null when it has none. */
        public readonly ?string $picture,
        /**
         * The name its mail goes out under. Null sends with the address alone.
         * When Mailset leaves it out (a server from before it), it reads as
         * null.
         */
        public readonly ?string $name,
        /**
         * What to call the people in `members` and `deactivated`, by address,
         * for those who have a name.
         *
         * @var array<string, string>|null
         */
        public readonly ?array $names = null,
        /** The id of the org it belongs to. */
        public readonly ?string $org = null,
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
            kind: Wire::enum(MailboxKind::class, $data['kind'] ?? null),
            members: Wire::list($data['members'] ?? null, Wire::string(...)),
            deactivated: isset($data['deactivated']) ? Wire::list($data['deactivated'], Wire::string(...)) : [],
            unread: Wire::int($data['unread'] ?? null),
            junk: Wire::int($data['junk'] ?? null),
            snoozed: Wire::int($data['snoozed'] ?? null),
            picture: isset($data['picture']) ? Wire::string($data['picture']) : null,
            name: isset($data['name']) ? Wire::string($data['name']) : null,
            names: isset($data['names']) ? Wire::map($data['names'], Wire::string(...)) : null,
            org: isset($data['org']) ? Wire::string($data['org']) : null,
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
            'kind' => $this->kind,
            'members' => $this->members,
            'deactivated' => $this->deactivated,
            'unread' => $this->unread,
            'junk' => $this->junk,
            'snoozed' => $this->snoozed,
            'picture' => $this->picture,
            'name' => $this->name,
        ];
        if ($this->names !== null) {
            $out['names'] = Wire::mapOut($this->names);
        }
        if ($this->org !== null) {
            $out['org'] = $this->org;
        }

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
