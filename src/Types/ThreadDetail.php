<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** ThreadDetail, as Mailset answers it. */
final class ThreadDetail implements \JsonSerializable
{
    public function __construct(
        /** The conversation as a list shows it. */
        public readonly Conversation $summary,
        /**
         * Its messages, oldest first.
         *
         * @var list<Message>
         */
        public readonly array $messages,
        /** While unread: the id of the message it was marked unread from. */
        public readonly ?string $unreadFrom,
        /**
         * Notes only the mailbox’s members see. Never mail.
         *
         * @var list<Note>
         */
        public readonly array $notes,
        /**
         * Its owner changes, oldest first.
         *
         * @var list<ThreadEvent>
         */
        public readonly array $events,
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
            summary: Conversation::fromArray(Wire::object($data['summary'] ?? null)),
            messages: Wire::list($data['messages'] ?? null, static fn (mixed $value) => Message::fromArray(Wire::object($value))),
            unreadFrom: isset($data['unreadFrom']) ? Wire::string($data['unreadFrom']) : null,
            notes: Wire::list($data['notes'] ?? null, static fn (mixed $value) => Note::fromArray(Wire::object($value))),
            events: Wire::list($data['events'] ?? null, static fn (mixed $value) => ThreadEvent::fromArray(Wire::object($value))),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'summary' => $this->summary,
            'messages' => $this->messages,
            'unreadFrom' => $this->unreadFrom,
            'notes' => $this->notes,
            'events' => $this->events,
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
