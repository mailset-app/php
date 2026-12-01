<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Conversation, as Mailset answers it. */
final class Conversation implements \JsonSerializable
{
    public function __construct(
        /** The conversation’s id. */
        public readonly string $id,
        /** The address of the mailbox it is in. */
        public readonly string $mailbox,
        /** Who it is from, as a list shows them. */
        public readonly string $from,
        /** Its subject. */
        public readonly string $subject,
        /** The start of its newest message. */
        public readonly string $snippet,
        /** How many messages it holds. */
        public readonly int $count,
        /** When its newest message is dated, in milliseconds since 1970. */
        public readonly int $latestAt,
        /** Whether it is unread. */
        public readonly bool $unread,
        /** Whether any of its messages is starred. */
        public readonly bool $starred,
        /** The Important marker: a person or a rule put it there. */
        public readonly bool $important,
        /** Where it is: the inbox, the archive, Trash or Junk. */
        public readonly Place|string $place,
        /** You’ve written in it, so it is in Sent. */
        public readonly bool $sent,
        /** Whether any of its messages has a file. */
        public readonly bool $hasAttachment,
        /**
         * The labels on it, by name.
         *
         * @var list<string>
         */
        public readonly array $labels,
        /**
         * When it comes back to your inbox, in milliseconds since 1970, if
         * you’ve snoozed it.
         */
        public readonly ?int $snoozedUntil,
        /** The sender’s picture, or null for initials. */
        public readonly ?PictureRef $picture,
        /**
         * The address its newest incoming message is from. Absent when nothing
         * in it came in.
         */
        public readonly ?string $fromAddress = null,
        /** Shared mailboxes only: who owns it, or null when anyone can take it. */
        public readonly ?PersonRef $assignee = null,
        /** Its inbox tab. Absent when sorting is off and there is one inbox. */
        public readonly InboxTabName|string|null $tab = null,
        /** It is waiting on an answer from you. */
        public readonly ?bool $needsReply = null,
        /** Why it looks forged. Absent when there is nothing to warn about. */
        public readonly ?PhishingWarning $phishing = null,
        /** It is back because something you sent got no answer. */
        public readonly ?bool $followUp = null,
        /**
         * The sender shown is someone in your org who is deactivated. Present
         * only when true. Always true.
         */
        public readonly ?bool $senderDeactivated = null,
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
            mailbox: Wire::string($data['mailbox'] ?? null),
            from: Wire::string($data['from'] ?? null),
            subject: Wire::string($data['subject'] ?? null),
            snippet: Wire::string($data['snippet'] ?? null),
            count: Wire::int($data['count'] ?? null),
            latestAt: Wire::int($data['latestAt'] ?? null),
            unread: Wire::bool($data['unread'] ?? null),
            starred: Wire::bool($data['starred'] ?? null),
            important: Wire::bool($data['important'] ?? null),
            place: Wire::enum(Place::class, $data['place'] ?? null),
            sent: Wire::bool($data['sent'] ?? null),
            hasAttachment: Wire::bool($data['hasAttachment'] ?? null),
            labels: Wire::list($data['labels'] ?? null, Wire::string(...)),
            snoozedUntil: isset($data['snoozedUntil']) ? Wire::int($data['snoozedUntil']) : null,
            picture: isset($data['picture']) ? PictureRef::fromArray(Wire::object($data['picture'])) : null,
            fromAddress: isset($data['fromAddress']) ? Wire::string($data['fromAddress']) : null,
            assignee: isset($data['assignee']) ? PersonRef::fromArray(Wire::object($data['assignee'])) : null,
            tab: isset($data['tab']) ? Wire::enum(InboxTabName::class, $data['tab']) : null,
            needsReply: isset($data['needsReply']) ? Wire::bool($data['needsReply']) : null,
            phishing: isset($data['phishing']) ? PhishingWarning::fromArray(Wire::object($data['phishing'])) : null,
            followUp: isset($data['followUp']) ? Wire::bool($data['followUp']) : null,
            senderDeactivated: isset($data['senderDeactivated']) ? Wire::bool($data['senderDeactivated']) : null,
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
            'mailbox' => $this->mailbox,
            'from' => $this->from,
            'subject' => $this->subject,
            'snippet' => $this->snippet,
            'count' => $this->count,
            'latestAt' => $this->latestAt,
            'unread' => $this->unread,
            'starred' => $this->starred,
            'important' => $this->important,
            'place' => $this->place,
            'sent' => $this->sent,
            'hasAttachment' => $this->hasAttachment,
            'labels' => $this->labels,
            'snoozedUntil' => $this->snoozedUntil,
            'picture' => $this->picture,
        ];
        if ($this->fromAddress !== null) {
            $out['fromAddress'] = $this->fromAddress;
        }
        if ($this->assignee !== null) {
            $out['assignee'] = $this->assignee;
        }
        if ($this->tab !== null) {
            $out['tab'] = $this->tab;
        }
        if ($this->needsReply !== null) {
            $out['needsReply'] = $this->needsReply;
        }
        if ($this->phishing !== null) {
            $out['phishing'] = $this->phishing;
        }
        if ($this->followUp !== null) {
            $out['followUp'] = $this->followUp;
        }
        if ($this->senderDeactivated !== null) {
            $out['senderDeactivated'] = $this->senderDeactivated;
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
