<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** CodeFound, as Mailset answers it. */
final class CodeFound implements \JsonSerializable
{
    public function __construct(
        /**
         * The code, as it was mailed: 4 to 8 digits, or 6 to 8 capitals and
         * digits.
         */
        public readonly string $code,
        /** The sender’s address. */
        public readonly string $from,
        /** The subject of the message it came in. */
        public readonly string $subject,
        /** When the message arrived, in ms since the epoch. */
        public readonly int $receivedAt,
        /** The mailbox the message is in. */
        public readonly string $mailboxAddress,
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
            code: Wire::string($data['code'] ?? null),
            from: Wire::string($data['from'] ?? null),
            subject: Wire::string($data['subject'] ?? null),
            receivedAt: Wire::int($data['receivedAt'] ?? null),
            mailboxAddress: Wire::string($data['mailboxAddress'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'code' => $this->code,
            'from' => $this->from,
            'subject' => $this->subject,
            'receivedAt' => $this->receivedAt,
            'mailboxAddress' => $this->mailboxAddress,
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
