<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Forward, as Mailset answers it. */
final class Forward implements \JsonSerializable
{
    public function __construct(
        public readonly string $mailbox,
        public readonly ?string $destination,
        public readonly ForwardState|string $state,
        /** What this state means for this mailbox, in words. */
        public readonly ?string $note,
        /** Forwards that failed since one last went through. */
        public readonly int $failures,
        /**
         * `never` wins if anyone in the mailbox, or any org admin or owner,
         * chose it.
         */
        public readonly ForwardPolicy|string $policy,
        /**
         * Admins and owners add and change it. Everyone in the mailbox can
         * read it.
         */
        public readonly bool $manageable,
        /**
         * The destination is one of the org’s own inbound routes (a product’s
         * hook).
         */
        public readonly bool $route,
        /** What the mailbox sends goes there too. Only a route takes it. */
        public readonly bool $sent,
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
            destination: isset($data['destination']) ? Wire::string($data['destination']) : null,
            state: Wire::enum(ForwardState::class, $data['state'] ?? null),
            note: isset($data['note']) ? Wire::string($data['note']) : null,
            failures: Wire::int($data['failures'] ?? null),
            policy: Wire::enum(ForwardPolicy::class, $data['policy'] ?? null),
            manageable: Wire::bool($data['manageable'] ?? null),
            route: Wire::bool($data['route'] ?? null),
            sent: Wire::bool($data['sent'] ?? null),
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
            'destination' => $this->destination,
            'state' => $this->state,
            'note' => $this->note,
            'failures' => $this->failures,
            'policy' => $this->policy,
            'manageable' => $this->manageable,
            'route' => $this->route,
            'sent' => $this->sent,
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
