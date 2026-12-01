<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** PlanLeftovers, as Mailset answers it. */
final class PlanLeftovers implements \JsonSerializable
{
    public function __construct(
        /**
         * Mailset read the zone. False: its DNS host has to be checked by
         * hand.
         */
        public readonly bool $visible,
        /**
         * @var list<Leftover>
         */
        public readonly array $found,
        /**
         * Each provider in `found`, and whether it still sends as the domain.
         *
         * @var list<LeftoverProvider>
         */
        public readonly array $providers,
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
            visible: Wire::bool($data['visible'] ?? null),
            found: Wire::list($data['found'] ?? null, static fn (mixed $value) => Leftover::fromArray(Wire::object($value))),
            providers: Wire::list($data['providers'] ?? null, static fn (mixed $value) => LeftoverProvider::fromArray(Wire::object($value))),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'visible' => $this->visible,
            'found' => $this->found,
            'providers' => $this->providers,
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
