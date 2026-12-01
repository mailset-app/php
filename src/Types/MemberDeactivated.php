<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** MemberDeactivated, as Mailset answers it. */
final class MemberDeactivated implements \JsonSerializable
{
    public function __construct(
        /** Always true. */
        public readonly bool $deactivated,
        public readonly int $sessionsEnded,
        /**
         * Nobody can open these now. Mail keeps arriving unless they’re in
         * `refusing`.
         *
         * @var list<string>
         */
        public readonly array $unattended,
        /**
         * New mail to these is refused, until someone reactivates or reassigns
         * them.
         *
         * @var list<string>
         */
        public readonly array $refusing,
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
            deactivated: Wire::bool($data['deactivated'] ?? null),
            sessionsEnded: Wire::int($data['sessionsEnded'] ?? null),
            unattended: Wire::list($data['unattended'] ?? null, Wire::string(...)),
            refusing: Wire::list($data['refusing'] ?? null, Wire::string(...)),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'deactivated' => $this->deactivated,
            'sessionsEnded' => $this->sessionsEnded,
            'unattended' => $this->unattended,
            'refusing' => $this->refusing,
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
