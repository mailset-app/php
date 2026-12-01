<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** InvitesResendResult, as Mailset answers it. */
final class InvitesResendResult implements \JsonSerializable
{
    public function __construct(
        /** The invite’s id: what `invites resend`, `extend` and `revoke` take. */
        public readonly string $id,
        /** The address invited. */
        public readonly string $email,
        /** The invite’s link, shown this once. */
        public readonly string $url,
        /** When the link stops working, in ms since the epoch. */
        public readonly int $expiresAt,
        /** The link went to the address by email too. */
        public readonly bool $emailed,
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
            id: Wire::string($data['id'] ?? null),
            email: Wire::string($data['email'] ?? null),
            url: Wire::string($data['url'] ?? null),
            expiresAt: Wire::int($data['expiresAt'] ?? null),
            emailed: Wire::bool($data['emailed'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'id' => $this->id,
            'email' => $this->email,
            'url' => $this->url,
            'expiresAt' => $this->expiresAt,
            'emailed' => $this->emailed,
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
