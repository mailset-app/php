<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Policies, as Mailset answers it. */
final class Policies implements \JsonSerializable
{
    public function __construct(
        /**
         * Forwarding rules: allowed with a `passkey` check, or `never`. When
         * Mailset leaves it out (a server from before it), it reads as
         * "passkey".
         */
        public readonly SettingsForwarding|string $forwarding,
        /**
         * Whether AI runs on shared mailboxes. When Mailset leaves it out (a
         * server from before it), it reads as true.
         */
        public readonly bool $sharedAi,
        /**
         * How long a new sign-in lasts, in days: 30, 7 or 0.5 (12 hours). When
         * Mailset leaves it out (a server from before it), it reads as 30.
         */
        public readonly int $sessionDays,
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
            forwarding: isset($data['forwarding']) ? Wire::enum(SettingsForwarding::class, $data['forwarding']) : Wire::enum(SettingsForwarding::class, 'passkey'),
            sharedAi: isset($data['sharedAi']) ? Wire::bool($data['sharedAi']) : Wire::bool(true),
            sessionDays: isset($data['sessionDays']) ? Wire::int($data['sessionDays']) : Wire::int(30),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'forwarding' => $this->forwarding,
            'sharedAi' => $this->sharedAi,
            'sessionDays' => $this->sessionDays,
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
