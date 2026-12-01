<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** SenderAccounts, as Mailset answers it. */
final class SenderAccounts implements \JsonSerializable
{
    public function __construct(
        /** Whether a Google org can be connected. */
        public readonly bool $available,
        public readonly ?SenderConnection $connection,
        /**
         * @var list<SenderAccount>
         */
        public readonly array $addresses,
        /**
         * Addresses past the most one call asks about: name a domain to see
         * them.
         */
        public readonly int $more,
        /** Why Google couldn’t answer for some or all of them. */
        public readonly ?string $problem,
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
            connection: isset($data['connection']) ? SenderConnection::fromArray(Wire::object($data['connection'])) : null,
            addresses: Wire::list($data['addresses'] ?? null, static fn (mixed $value) => SenderAccount::fromArray(Wire::object($value))),
            more: Wire::int($data['more'] ?? null),
            problem: isset($data['problem']) ? Wire::string($data['problem']) : null,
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
            'addresses' => $this->addresses,
            'more' => $this->more,
            'problem' => $this->problem,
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
