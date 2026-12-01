<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** FollowUp, as Mailset answers it. */
final class FollowUp implements \JsonSerializable
{
    public function __construct(
        public readonly string $threadId,
        public readonly string $mailbox,
        public readonly string $subject,
        public readonly int $sentAt,
        /** Null while it’s waiting. */
        public readonly ?int $remindedAt,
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
            threadId: Wire::string($data['threadId'] ?? null),
            mailbox: Wire::string($data['mailbox'] ?? null),
            subject: Wire::string($data['subject'] ?? null),
            sentAt: Wire::int($data['sentAt'] ?? null),
            remindedAt: isset($data['remindedAt']) ? Wire::int($data['remindedAt']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'threadId' => $this->threadId,
            'mailbox' => $this->mailbox,
            'subject' => $this->subject,
            'sentAt' => $this->sentAt,
            'remindedAt' => $this->remindedAt,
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
