<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** MemberPlan, as Mailset answers it. */
final class MemberPlan implements \JsonSerializable
{
    public function __construct(
        public readonly string $email,
        public readonly Role|string $role,
        /** Signed-in devices and API tokens that stop working. */
        public readonly int $sessions,
        /**
         * Nobody else can open these.
         *
         * @var list<string>
         */
        public readonly array $onlyTheirs,
        /**
         * Other people keep these.
         *
         * @var list<string>
         */
        public readonly array $shared,
        /** Mail waiting for its time, which won’t go. */
        public readonly int $scheduled,
        public readonly int $drafts,
        /**
         * When Mailset leaves it out (a server from before it), it reads as
         * [].
         *
         * @var list<EndingKey>
         */
        public readonly array $appKeys,
        /** When Mailset leaves it out (a server from before it), it reads as 0. */
        public readonly int $appKeysElsewhere,
        /**
         * When Mailset leaves it out (a server from before it), it reads as
         * null.
         */
        public readonly ?MemberPlanSeatFreed $seatFreed,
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
            role: Wire::enum(Role::class, $data['role'] ?? null),
            sessions: Wire::int($data['sessions'] ?? null),
            onlyTheirs: Wire::list($data['onlyTheirs'] ?? null, Wire::string(...)),
            shared: Wire::list($data['shared'] ?? null, Wire::string(...)),
            scheduled: Wire::int($data['scheduled'] ?? null),
            drafts: Wire::int($data['drafts'] ?? null),
            appKeys: isset($data['appKeys']) ? Wire::list($data['appKeys'], static fn (mixed $value) => EndingKey::fromArray(Wire::object($value))) : [],
            appKeysElsewhere: isset($data['appKeysElsewhere']) ? Wire::int($data['appKeysElsewhere']) : Wire::int(0),
            seatFreed: isset($data['seatFreed']) ? MemberPlanSeatFreed::fromArray(Wire::object($data['seatFreed'])) : null,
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
            'role' => $this->role,
            'sessions' => $this->sessions,
            'onlyTheirs' => $this->onlyTheirs,
            'shared' => $this->shared,
            'scheduled' => $this->scheduled,
            'drafts' => $this->drafts,
            'appKeys' => $this->appKeys,
            'appKeysElsewhere' => $this->appKeysElsewhere,
            'seatFreed' => $this->seatFreed,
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
