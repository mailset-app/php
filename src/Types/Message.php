<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Message, as Mailset answers it. */
final class Message implements \JsonSerializable
{
    public function __construct(
        /** The message’s id. */
        public readonly string $id,
        /** The sender’s name, or null when the message gave none. */
        public readonly ?string $fromName,
        /** The sender’s address. */
        public readonly string $fromAddress,
        /**
         * The addresses in To and Cc.
         *
         * @var list<string>
         */
        public readonly array $to,
        /** When it is dated, in milliseconds since 1970. */
        public readonly int $sentAt,
        /** Its text. */
        public readonly string $text,
        /**
         * Its HTML part as it arrived. Null for plain mail, mail sent from
         * here, and anything very large.
         */
        public readonly ?string $html,
        /** How it arrived. Null on mail sent from here. */
        public readonly ?MessageAuth $auth,
        /** It was sent from this mailbox. */
        public readonly bool $outgoing,
        /** Whether it is starred. */
        public readonly bool $starred,
        /**
         * Its files.
         *
         * @var list<Attachment>
         */
        public readonly array $attachments,
        /** The sender’s picture, or null for initials. */
        public readonly ?PictureRef $picture,
        /**
         * Where the sender asked for replies to go, when that isn’t just their
         * From. Absent for most mail.
         *
         * @var list<MessageReplyToItem>|null
         */
        public readonly ?array $replyTo = null,
        /**
         * Sent by someone in your org who is deactivated. Present only when
         * true. Always true.
         */
        public readonly ?bool $deactivated = null,
        /**
         * A way to leave this sender’s list. Absent when the message offers
         * none.
         */
        public readonly ?UnsubscribeOffer $unsubscribe = null,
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
            fromName: isset($data['fromName']) ? Wire::string($data['fromName']) : null,
            fromAddress: Wire::string($data['fromAddress'] ?? null),
            to: Wire::list($data['to'] ?? null, Wire::string(...)),
            sentAt: Wire::int($data['sentAt'] ?? null),
            text: Wire::string($data['text'] ?? null),
            html: isset($data['html']) ? Wire::string($data['html']) : null,
            auth: isset($data['auth']) ? MessageAuth::fromArray(Wire::object($data['auth'])) : null,
            outgoing: Wire::bool($data['outgoing'] ?? null),
            starred: Wire::bool($data['starred'] ?? null),
            attachments: Wire::list($data['attachments'] ?? null, static fn (mixed $value) => Attachment::fromArray(Wire::object($value))),
            picture: isset($data['picture']) ? PictureRef::fromArray(Wire::object($data['picture'])) : null,
            replyTo: isset($data['replyTo']) ? Wire::list($data['replyTo'], static fn (mixed $value) => MessageReplyToItem::fromArray(Wire::object($value))) : null,
            deactivated: isset($data['deactivated']) ? Wire::bool($data['deactivated']) : null,
            unsubscribe: isset($data['unsubscribe']) ? UnsubscribeOffer::fromArray(Wire::object($data['unsubscribe'])) : null,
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
            'fromName' => $this->fromName,
            'fromAddress' => $this->fromAddress,
            'to' => $this->to,
            'sentAt' => $this->sentAt,
            'text' => $this->text,
            'html' => $this->html,
            'auth' => $this->auth,
            'outgoing' => $this->outgoing,
            'starred' => $this->starred,
            'attachments' => $this->attachments,
            'picture' => $this->picture,
        ];
        if ($this->replyTo !== null) {
            $out['replyTo'] = $this->replyTo;
        }
        if ($this->deactivated !== null) {
            $out['deactivated'] = $this->deactivated;
        }
        if ($this->unsubscribe !== null) {
            $out['unsubscribe'] = $this->unsubscribe;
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
