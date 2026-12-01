<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** RuleRun, as Mailset answers it. */
final class RuleRun implements \JsonSerializable
{
    public function __construct(
        /** The run’s id. */
        public readonly string $id,
        /** `running`, `done` or `failed`. */
        public readonly RuleRunState|string $state,
        /** Conversations looked at so far. */
        public readonly int $scanned,
        /** Of those, how many the rule changed. */
        public readonly int $changed,
        public readonly ?string $reason,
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
            state: Wire::enum(RuleRunState::class, $data['state'] ?? null),
            scanned: Wire::int($data['scanned'] ?? null),
            changed: Wire::int($data['changed'] ?? null),
            reason: isset($data['reason']) ? Wire::string($data['reason']) : null,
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
            'state' => $this->state,
            'scanned' => $this->scanned,
            'changed' => $this->changed,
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
