<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** GrantDomain, as Mailset answers it. */
final class GrantDomain implements \JsonSerializable
{
    public function __construct(
        /** The domain’s name. */
        public readonly string $name,
        /** Whether the domain can send: `pending`, `ready` or `blocked`. */
        public readonly SendingState|string $sending,
        /**
         * The addresses it sends as, on that domain. Null: any address there,
         * the opt-in for a domain where nobody has an address of their own.
         * When Mailset leaves it out (a server from before it), it reads as
         * null.
         *
         * @var list<string>|null
         */
        public readonly ?array $from,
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
            name: Wire::string($data['name'] ?? null),
            sending: Wire::enum(SendingState::class, $data['sending'] ?? null),
            from: isset($data['from']) ? Wire::list($data['from'], Wire::string(...)) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'name' => $this->name,
            'sending' => $this->sending,
            'from' => $this->from,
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
