<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** GrantMailbox, as Mailset answers it. */
final class GrantMailbox implements \JsonSerializable
{
    public function __construct(
        /** The mailbox’s address. */
        public readonly string $address,
        /**
         * What the app may do with it: `read`, `send` or both.
         *
         * @var list<GrantMailboxAccessItem|string>
         */
        public readonly array $access,
        /**
         * The addresses it may send as. Empty without send access.
         *
         * @var list<string>
         */
        public readonly array $sendAs,
        /**
         * Whether the mailbox’s domain can send: `pending`, `ready` or
         * `blocked`.
         */
        public readonly SendingState|string $sending,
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
            address: Wire::string($data['address'] ?? null),
            access: Wire::list($data['access'] ?? null, static fn (mixed $value) => Wire::enum(GrantMailboxAccessItem::class, $value)),
            sendAs: Wire::list($data['sendAs'] ?? null, Wire::string(...)),
            sending: Wire::enum(SendingState::class, $data['sending'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'address' => $this->address,
            'access' => $this->access,
            'sendAs' => $this->sendAs,
            'sending' => $this->sending,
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
