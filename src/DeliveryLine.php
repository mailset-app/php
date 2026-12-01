<?php

declare(strict_types=1);

namespace Mailset;

/**
 * One recipient's line in the delivery log: a message to three people has
 * three. Addresses and outcomes only, never a subject or anything from the
 * body.
 */
final class DeliveryLine implements \JsonSerializable
{
    public function __construct(
        /** The line's id. */
        public readonly string $id,
        /** When it happened, in ms since the epoch. */
        public readonly int $at,
        /**
         * Who sent it: for a mailbox key, the mailbox it left from, whichever
         * of its addresses was in From; for a domain key, the From address.
         */
        public readonly ?string $sender,
        /** The address it went to. */
        public readonly string $recipient,
        /**
         * What became of it. `sent`: Mailset handed it on. `delivered`: the
         * recipient's server took it. `delayed`: that server asked to try
         * later, and it will be. `bounced`: it came back. `complained`: the
         * recipient marked it as spam. `rejected`: it was refused before it
         * left. `expired`: its `deliverBy` came while it waited. `skipped`:
         * Mailset left the address out on purpose. A status this version
         * doesn't know yet shows as Mailset names it.
         *
         * @var 'sent'|'delivered'|'delayed'|'bounced'|'complained'|'rejected'|'expired'|'skipped'|string
         */
        public readonly string $status,
        /** Why, in words for people, when the status needs saying why. */
        public readonly ?string $reason,
        /** The send this line is about: the `id` its receipt answered. */
        public readonly ?string $message = null,
        /** Its Message-ID header, without the angle brackets: `messageId` from `send`. */
        public readonly ?string $messageId = null,
        /** Which client sent it. Null when its request named none. */
        public readonly ?DeliveryClient $client = null,
    ) {
    }

    /** @return array{id: string, at: int, sender: string|null, recipient: string, status: string, reason: string|null, message?: string, messageId?: string, client: DeliveryClient|null} */
    public function jsonSerialize(): array
    {
        $out = [
            'id' => $this->id,
            'at' => $this->at,
            'sender' => $this->sender,
            'recipient' => $this->recipient,
            'status' => $this->status,
            'reason' => $this->reason,
        ];
        if ($this->message !== null) {
            $out['message'] = $this->message;
        }
        if ($this->messageId !== null) {
            $out['messageId'] = $this->messageId;
        }
        $out['client'] = $this->client;

        return $out;
    }
}
