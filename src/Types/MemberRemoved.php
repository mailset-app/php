<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** MemberRemoved, as Mailset answers it. */
final class MemberRemoved implements \JsonSerializable
{
    public function __construct(
        /** Always true. */
        public readonly bool $removed,
        public readonly int $sessionsEnded,
        /**
         * Now held by the person named.
         *
         * @var list<string>
         */
        public readonly array $reassigned,
        /**
         * Nobody can open these now. They keep receiving mail until an admin
         * decides.
         *
         * @var list<string>
         */
        public readonly array $unattended,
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
            removed: Wire::bool($data['removed'] ?? null),
            sessionsEnded: Wire::int($data['sessionsEnded'] ?? null),
            reassigned: Wire::list($data['reassigned'] ?? null, Wire::string(...)),
            unattended: Wire::list($data['unattended'] ?? null, Wire::string(...)),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'removed' => $this->removed,
            'sessionsEnded' => $this->sessionsEnded,
            'reassigned' => $this->reassigned,
            'unattended' => $this->unattended,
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
