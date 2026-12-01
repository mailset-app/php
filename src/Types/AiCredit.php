<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** AiCredit, as Mailset answers it. */
final class AiCredit implements \JsonSerializable
{
    public function __construct(
        /** The first day of this month, UTC. */
        public readonly string $from,
        /** Null: no credit limits it. */
        public readonly ?float $usd,
        /**
         * What calls on Mailset’s key were worth this month, at the price
         * list.
         */
        public readonly float $usedUsd,
        /**
         * @var list<AiCreditUnit>
         */
        public readonly array $units,
        /** The same in plain words: "about 4,200 sorted emails, 37 drafts". */
        public readonly string $usedWords,
        public readonly AiCreditDisplay|string $display,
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
            from: Wire::string($data['from'] ?? null),
            usd: isset($data['usd']) ? Wire::float($data['usd']) : null,
            usedUsd: Wire::float($data['usedUsd'] ?? null),
            units: Wire::list($data['units'] ?? null, static fn (mixed $value) => AiCreditUnit::fromArray(Wire::object($value))),
            usedWords: Wire::string($data['usedWords'] ?? null),
            display: Wire::enum(AiCreditDisplay::class, $data['display'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'from' => $this->from,
            'usd' => $this->usd,
            'usedUsd' => $this->usedUsd,
            'units' => $this->units,
            'usedWords' => $this->usedWords,
            'display' => $this->display,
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
