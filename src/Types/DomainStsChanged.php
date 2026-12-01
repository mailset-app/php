<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** DomainStsChanged, as Mailset answers it. */
final class DomainStsChanged implements \JsonSerializable
{
    public function __construct(
        public readonly Domain $domain,
        /** Whether Mailset wrote the new policy id to DNS itself. */
        public readonly bool $published,
        /** When it didn’t: the record to publish so senders notice the change. */
        public readonly ?string $publishRecord,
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
            domain: Domain::fromArray(Wire::object($data['domain'] ?? null)),
            published: Wire::bool($data['published'] ?? null),
            publishRecord: isset($data['publishRecord']) ? Wire::string($data['publishRecord']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'domain' => $this->domain,
            'published' => $this->published,
            'publishRecord' => $this->publishRecord,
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
