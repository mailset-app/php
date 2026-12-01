<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Storage, as Mailset answers it. */
final class Storage implements \JsonSerializable
{
    public function __construct(
        /**
         * @var list<MailboxUsage>
         */
        public readonly array $mailboxes,
        /**
         * Photos saved on contacts, which belong to the person and not a
         * mailbox.
         */
        public readonly int $contactPhotos,
        public readonly int $bytes,
        public readonly int $messages,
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
            mailboxes: Wire::list($data['mailboxes'] ?? null, static fn (mixed $value) => MailboxUsage::fromArray(Wire::object($value))),
            contactPhotos: Wire::int($data['contactPhotos'] ?? null),
            bytes: Wire::int($data['bytes'] ?? null),
            messages: Wire::int($data['messages'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'mailboxes' => $this->mailboxes,
            'contactPhotos' => $this->contactPhotos,
            'bytes' => $this->bytes,
            'messages' => $this->messages,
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
