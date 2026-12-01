<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** GmailRequirement, as Mailset answers it. */
final class GmailRequirement implements \JsonSerializable
{
    public function __construct(
        public readonly GmailRequirementRequirement|string $requirement,
        public readonly bool $compliant,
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
            requirement: Wire::enum(GmailRequirementRequirement::class, $data['requirement'] ?? null),
            compliant: Wire::bool($data['compliant'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'requirement' => $this->requirement,
            'compliant' => $this->compliant,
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
