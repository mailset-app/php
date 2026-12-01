<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** SkippedRecipient, as Mailset answers it. */
final class SkippedRecipient implements \JsonSerializable
{
    public function __construct(
        /** The address that was left out. */
        public readonly string $address,
        /**
         * `private_relay`: an Apple Hide My Email address. `disposable`: a
         * temporary inbox. `unsubscribed`: it unsubscribed from this mailbox’s
         * promotional mail.
         */
        public readonly SkippedRecipientReason|string $reason,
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
            reason: Wire::enum(SkippedRecipientReason::class, $data['reason'] ?? null),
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
            'reason' => $this->reason,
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
