<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Vacation, as Mailset answers it. */
final class Vacation implements \JsonSerializable
{
    public function __construct(
        public readonly string $mailbox,
        public readonly bool $on,
        public readonly string $subject,
        public readonly string $text,
        public readonly ?int $startsAt,
        public readonly ?int $endsAt,
        public readonly VacationState|string $state,
        /** Why it isn’t replying right now, in words. */
        public readonly ?string $note,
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
            on: Wire::bool($data['on'] ?? null),
            subject: Wire::string($data['subject'] ?? null),
            text: Wire::string($data['text'] ?? null),
            startsAt: isset($data['startsAt']) ? Wire::int($data['startsAt']) : null,
            endsAt: isset($data['endsAt']) ? Wire::int($data['endsAt']) : null,
            state: Wire::enum(VacationState::class, $data['state'] ?? null),
            note: isset($data['note']) ? Wire::string($data['note']) : null,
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
            'on' => $this->on,
            'subject' => $this->subject,
            'text' => $this->text,
            'startsAt' => $this->startsAt,
            'endsAt' => $this->endsAt,
            'state' => $this->state,
            'note' => $this->note,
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
