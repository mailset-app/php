<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** MemberDeletion, as Mailset answers it. */
final class MemberDeletion implements \JsonSerializable
{
    public function __construct(
        public readonly int $scheduledFor,
        /** Who got the mailboxes only they could open. */
        public readonly ?string $handedTo,
        /**
         * @var list<string>
         */
        public readonly array $mailboxes,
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
            scheduledFor: Wire::int($data['scheduledFor'] ?? null),
            handedTo: isset($data['handedTo']) ? Wire::string($data['handedTo']) : null,
            mailboxes: Wire::list($data['mailboxes'] ?? null, Wire::string(...)),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'scheduledFor' => $this->scheduledFor,
            'handedTo' => $this->handedTo,
            'mailboxes' => $this->mailboxes,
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
