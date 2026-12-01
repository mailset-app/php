<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** OrgMailbox, as Mailset answers it. */
final class OrgMailbox implements \JsonSerializable
{
    public function __construct(
        public readonly string $id,
        public readonly string $address,
        public readonly MailboxKind|string $kind,
        /**
         * @var list<OrgMailboxPeopleItem>
         */
        public readonly array $people,
        /**
         * @var list<string>
         */
        public readonly array $aliases,
        /** False: mail to it is refused. */
        public readonly bool $receiving,
        /**
         * Set when its brake stopped the mail people write from it. An owner
         * or admin ends it with `mailboxes.resume`.
         */
        public readonly ?SendingPause $paused,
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
            address: Wire::string($data['address'] ?? null),
            kind: Wire::enum(MailboxKind::class, $data['kind'] ?? null),
            people: Wire::list($data['people'] ?? null, static fn (mixed $value) => OrgMailboxPeopleItem::fromArray(Wire::object($value))),
            aliases: Wire::list($data['aliases'] ?? null, Wire::string(...)),
            receiving: Wire::bool($data['receiving'] ?? null),
            paused: isset($data['paused']) ? SendingPause::fromArray(Wire::object($data['paused'])) : null,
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
            'address' => $this->address,
            'kind' => $this->kind,
            'people' => $this->people,
            'aliases' => $this->aliases,
            'receiving' => $this->receiving,
            'paused' => $this->paused,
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
