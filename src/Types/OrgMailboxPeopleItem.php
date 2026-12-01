<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** OrgMailboxPeopleItem, as Mailset answers it. */
final class OrgMailboxPeopleItem implements \JsonSerializable
{
    public function __construct(
        public readonly string $email,
        public readonly MailboxAccess|string $access,
        public readonly bool $deactivated,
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
            email: Wire::string($data['email'] ?? null),
            access: Wire::enum(MailboxAccess::class, $data['access'] ?? null),
            deactivated: Wire::bool($data['deactivated'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'email' => $this->email,
            'access' => $this->access,
            'deactivated' => $this->deactivated,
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
