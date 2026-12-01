<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Import, as Mailset answers it. */
final class Import implements \JsonSerializable
{
    public function __construct(
        /** The import’s id. */
        public readonly string $id,
        /** The mailbox the mail is copied into. */
        public readonly string $mailbox,
        /**
         * The addresses whose mail is copied: the mailbox’s own and its
         * aliases.
         *
         * @var list<string>
         */
        public readonly array $addresses,
        /** The Google account it copies from, once connected. */
        public readonly ?string $account,
        /** How far along it is. */
        public readonly ImportState|string $state,
        /** Messages found so far. */
        public readonly int $total,
        /** Messages copied so far. */
        public readonly int $imported,
        /** Messages left out so far. */
        public readonly int $skipped,
        /** Why it failed, when it did. */
        public readonly ?string $reason,
        /**
         * It is waiting because the org’s plan ended. It carries on once the
         * plan is live again.
         */
        public readonly bool $paused,
        /** When it started, in milliseconds since 1970. */
        public readonly int $createdAt,
        /** When it finished, in milliseconds since 1970, or null while it runs. */
        public readonly ?int $finishedAt,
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
            mailbox: Wire::string($data['mailbox'] ?? null),
            addresses: Wire::list($data['addresses'] ?? null, Wire::string(...)),
            account: isset($data['account']) ? Wire::string($data['account']) : null,
            state: Wire::enum(ImportState::class, $data['state'] ?? null),
            total: Wire::int($data['total'] ?? null),
            imported: Wire::int($data['imported'] ?? null),
            skipped: Wire::int($data['skipped'] ?? null),
            reason: isset($data['reason']) ? Wire::string($data['reason']) : null,
            paused: Wire::bool($data['paused'] ?? null),
            createdAt: Wire::int($data['createdAt'] ?? null),
            finishedAt: isset($data['finishedAt']) ? Wire::int($data['finishedAt']) : null,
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
            'mailbox' => $this->mailbox,
            'addresses' => $this->addresses,
            'account' => $this->account,
            'state' => $this->state,
            'total' => $this->total,
            'imported' => $this->imported,
            'skipped' => $this->skipped,
            'reason' => $this->reason,
            'paused' => $this->paused,
            'createdAt' => $this->createdAt,
            'finishedAt' => $this->finishedAt,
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
