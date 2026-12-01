<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** PostmasterStatus, as Mailset answers it. */
final class PostmasterStatus implements \JsonSerializable
{
    public function __construct(
        /** Whether a Google account can be connected. */
        public readonly bool $available,
        public readonly ?PostmasterConnection $connection,
        /**
         * @var list<PostmasterDomain>
         */
        public readonly array $domains,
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
            available: Wire::bool($data['available'] ?? null),
            connection: isset($data['connection']) ? PostmasterConnection::fromArray(Wire::object($data['connection'])) : null,
            domains: Wire::list($data['domains'] ?? null, static fn (mixed $value) => PostmasterDomain::fromArray(Wire::object($value))),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'available' => $this->available,
            'connection' => $this->connection,
            'domains' => $this->domains,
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
