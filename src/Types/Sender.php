<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Sender, as Mailset answers it. */
final class Sender implements \JsonSerializable
{
    public function __construct(
        /** The mailbox they write to. */
        public readonly string $mailbox,
        /** Their address. */
        public readonly string $address,
        /** Their name, or null when their mail gave none. */
        public readonly ?string $name,
        /** `new` until you decide, then `allowed` or `blocked`. */
        public readonly SenderState|string $state,
        /** How many messages of theirs are kept, outside Junk and Trash. */
        public readonly int $count,
        /** How many of those were opened. */
        public readonly int $opened,
        /** How many arrived in the last 90 days. */
        public readonly int $recent,
        /** How many of the recent ones were opened. */
        public readonly int $recentOpened,
        /**
         * When their first message came, in milliseconds since 1970. Null when
         * nothing of theirs is kept.
         */
        public readonly ?int $firstAt,
        /**
         * When their newest message came, in milliseconds since 1970. Null
         * when nothing of theirs is kept.
         */
        public readonly ?int $lastAt,
        /** The tab their latest conversation is in. */
        public readonly InboxTabName|string|null $tab,
        /** What their latest message is about, for a sender still to decide on. */
        public readonly ?string $subject,
        /** When they were blocked, in milliseconds since 1970, or null. */
        public readonly ?int $blockedAt,
        /** How many of their messages were discarded since the block. */
        public readonly int $discarded,
        /** A blocked sender: whether they were asked to stop sending, too. */
        public readonly UnsubscribeState|string|null $unsubscribe,
        /** Their picture, or null for initials. */
        public readonly ?PictureRef $picture,
        /**
         * Mailset’s own sign-in, security and billing mail: never new, and it
         * can’t be blocked. Present only when true. Always true.
         */
        public readonly ?bool $mailset = null,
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
            mailbox: Wire::string($data['mailbox'] ?? null),
            address: Wire::string($data['address'] ?? null),
            name: isset($data['name']) ? Wire::string($data['name']) : null,
            state: Wire::enum(SenderState::class, $data['state'] ?? null),
            count: Wire::int($data['count'] ?? null),
            opened: Wire::int($data['opened'] ?? null),
            recent: Wire::int($data['recent'] ?? null),
            recentOpened: Wire::int($data['recentOpened'] ?? null),
            firstAt: isset($data['firstAt']) ? Wire::int($data['firstAt']) : null,
            lastAt: isset($data['lastAt']) ? Wire::int($data['lastAt']) : null,
            tab: isset($data['tab']) ? Wire::enum(InboxTabName::class, $data['tab']) : null,
            subject: isset($data['subject']) ? Wire::string($data['subject']) : null,
            blockedAt: isset($data['blockedAt']) ? Wire::int($data['blockedAt']) : null,
            discarded: Wire::int($data['discarded'] ?? null),
            unsubscribe: isset($data['unsubscribe']) ? Wire::enum(UnsubscribeState::class, $data['unsubscribe']) : null,
            picture: isset($data['picture']) ? PictureRef::fromArray(Wire::object($data['picture'])) : null,
            mailset: isset($data['mailset']) ? Wire::bool($data['mailset']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'mailbox' => $this->mailbox,
            'address' => $this->address,
            'name' => $this->name,
            'state' => $this->state,
            'count' => $this->count,
            'opened' => $this->opened,
            'recent' => $this->recent,
            'recentOpened' => $this->recentOpened,
            'firstAt' => $this->firstAt,
            'lastAt' => $this->lastAt,
            'tab' => $this->tab,
            'subject' => $this->subject,
            'blockedAt' => $this->blockedAt,
            'discarded' => $this->discarded,
            'unsubscribe' => $this->unsubscribe,
            'picture' => $this->picture,
        ];
        if ($this->mailset !== null) {
            $out['mailset'] = $this->mailset;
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
