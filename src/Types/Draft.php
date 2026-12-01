<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Draft, as Mailset answers it. */
final class Draft implements \JsonSerializable
{
    public function __construct(
        /** The draft’s id. */
        public readonly string $id,
        /** The mailbox it would be sent from. */
        public readonly string $mailbox,
        /** The From address: the mailbox’s own or one of its aliases. */
        public readonly string $from,
        /** The To addresses, as typed. */
        public readonly string $to,
        /** The Cc addresses, as typed. */
        public readonly string $cc,
        /** The Bcc addresses, as typed. */
        public readonly string $bcc,
        /** Its subject. */
        public readonly string $subject,
        /** Its text. */
        public readonly string $text,
        /** The conversation it answers, or null for a new one. */
        public readonly ?string $threadId,
        /** When it was last saved, in milliseconds since 1970. */
        public readonly int $updatedAt,
        /**
         * Its files.
         *
         * @var list<DraftFile>
         */
        public readonly array $files,
        /** The text carries formatting marks, so it goes out formatted. */
        public readonly bool $markdown,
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
            to: Wire::string($data['to'] ?? null),
            cc: Wire::string($data['cc'] ?? null),
            bcc: Wire::string($data['bcc'] ?? null),
            subject: Wire::string($data['subject'] ?? null),
            text: Wire::string($data['text'] ?? null),
            threadId: isset($data['threadId']) ? Wire::string($data['threadId']) : null,
            updatedAt: Wire::int($data['updatedAt'] ?? null),
            files: Wire::list($data['files'] ?? null, static fn (mixed $value) => DraftFile::fromArray(Wire::object($value))),
            markdown: Wire::bool($data['markdown'] ?? null),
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
            'to' => $this->to,
            'cc' => $this->cc,
            'bcc' => $this->bcc,
            'subject' => $this->subject,
            'text' => $this->text,
            'threadId' => $this->threadId,
            'updatedAt' => $this->updatedAt,
            'files' => $this->files,
            'markdown' => $this->markdown,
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
