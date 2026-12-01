<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** KeyStatus, as Mailset answers it. */
final class KeyStatus implements \JsonSerializable
{
    public function __construct(
        /**
         * The app’s id: what `grants revoke`, `grants renew` and `grants
         * resume` take.
         */
        public readonly string $id,
        /** The name it was approved with. */
        public readonly string $name,
        /** When it was connected, in ms since the epoch. */
        public readonly int $createdAt,
        /** When it last made a call, in ms since the epoch. */
        public readonly int $lastSeenAt,
        /**
         * When its key stops working, in ms since the epoch: 90 days after its
         * last call. Moves forward whenever the app uses it.
         */
        public readonly int $expiresAt,
        /**
         * Why its own brake stopped its mail, or null while it may send. When
         * Mailset leaves it out (a server from before it), it reads as null.
         */
        public readonly ?string $paused,
        /**
         * The mailboxes it reaches, and what it may do with each.
         *
         * @var list<GrantMailbox>
         */
        public readonly array $mailboxes,
        /**
         * For a domain key: the sending-only domain it sends from, with no
         * mailbox, and the addresses it sends as there. Empty for any other
         * key. When Mailset leaves it out (a server from before it), it reads
         * as [].
         *
         * @var list<GrantDomain>
         */
        public readonly array $domains,
        /**
         * The org whose campaigns it runs, for a campaigns key. Null for any
         * other. When Mailset leaves it out (a server from before it), it
         * reads as null.
         */
        public readonly ?KeyStatusCampaigns $campaigns,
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
            name: Wire::string($data['name'] ?? null),
            createdAt: Wire::int($data['createdAt'] ?? null),
            lastSeenAt: Wire::int($data['lastSeenAt'] ?? null),
            expiresAt: Wire::int($data['expiresAt'] ?? null),
            paused: isset($data['paused']) ? Wire::string($data['paused']) : null,
            mailboxes: Wire::list($data['mailboxes'] ?? null, static fn (mixed $value) => GrantMailbox::fromArray(Wire::object($value))),
            domains: isset($data['domains']) ? Wire::list($data['domains'], static fn (mixed $value) => GrantDomain::fromArray(Wire::object($value))) : [],
            campaigns: isset($data['campaigns']) ? KeyStatusCampaigns::fromArray(Wire::object($data['campaigns'])) : null,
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
            'name' => $this->name,
            'createdAt' => $this->createdAt,
            'lastSeenAt' => $this->lastSeenAt,
            'expiresAt' => $this->expiresAt,
            'paused' => $this->paused,
            'mailboxes' => $this->mailboxes,
            'domains' => $this->domains,
            'campaigns' => $this->campaigns,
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
