<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** DeletionPlanRemoves, as Mailset answers it. */
final class DeletionPlanRemoves implements \JsonSerializable
{
    public function __construct(
        /**
         * @var list<MailboxUsage>
         */
        public readonly array $mailboxes,
        /**
         * @var list<string>
         */
        public readonly array $orgs,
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
            mailboxes: Wire::list($data['mailboxes'] ?? null, static fn (mixed $value) => MailboxUsage::fromArray(Wire::object($value))),
            orgs: Wire::list($data['orgs'] ?? null, Wire::string(...)),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'mailboxes' => $this->mailboxes,
            'orgs' => $this->orgs,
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
