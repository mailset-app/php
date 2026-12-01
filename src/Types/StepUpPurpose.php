<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** StepUpPurpose, as Mailset answers it. */
final class StepUpPurpose implements \JsonSerializable
{
    public function __construct(
        /**
         * What the action is about: a `domain`, a `mailbox`, a `member` and so
         * on.
         */
        public readonly StepUpPurposeKind|string $kind,
        /** The action itself, as text a passkey check is made for. */
        public readonly string $id,
        /** The org it’s in. Null for an action on your own account. */
        public readonly ?string $org,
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
            kind: Wire::enum(StepUpPurposeKind::class, $data['kind'] ?? null),
            id: Wire::string($data['id'] ?? null),
            org: isset($data['org']) ? Wire::string($data['org']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'kind' => $this->kind,
            'id' => $this->id,
            'org' => $this->org,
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
