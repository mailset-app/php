<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** One shape of SendingResult. */
final class SendingResultRefused extends SendingResult
{
    public function __construct(
        /** The envelope address. */
        public readonly string $address,
        /**
         * Why it wasn’t taken. `suppressed`: the address bounced or reported
         * spam from this domain before. `invalid`: the message is wrong, or
         * the address can’t or won’t get it. `paused`: the domain is paused or
         * isn’t ready.
         */
        public readonly SendingRefusal|string $refused,
        /** The refusal, in words. */
        public readonly string $reason,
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
            refused: Wire::enum(SendingRefusal::class, $data['refused'] ?? null),
            reason: Wire::string($data['reason'] ?? null),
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
            'refused' => $this->refused,
            'reason' => $this->reason,
        ];

        return (object) $out;
    }
}
