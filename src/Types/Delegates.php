<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Delegates, as Mailset answers it. */
final class Delegates implements \JsonSerializable
{
    public function __construct(
        public readonly string $mailbox,
        /**
         * @var list<string>
         */
        public readonly array $owners,
        /**
         * @var list<string>
         */
        public readonly array $delegates,
        /**
         * Delegates or owners who are deactivated, kept so you can see them.
         *
         * @var list<string>
         */
        public readonly array $deactivated,
        /** You hold this mailbox, so you can change who else does. */
        public readonly bool $canChange,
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
            mailbox: Wire::string($data['mailbox'] ?? null),
            owners: Wire::list($data['owners'] ?? null, Wire::string(...)),
            delegates: Wire::list($data['delegates'] ?? null, Wire::string(...)),
            deactivated: Wire::list($data['deactivated'] ?? null, Wire::string(...)),
            canChange: Wire::bool($data['canChange'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'mailbox' => $this->mailbox,
            'owners' => $this->owners,
            'delegates' => $this->delegates,
            'deactivated' => $this->deactivated,
            'canChange' => $this->canChange,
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
