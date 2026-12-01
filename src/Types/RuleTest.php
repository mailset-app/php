<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** RuleTest, as Mailset answers it. */
final class RuleTest implements \JsonSerializable
{
    public function __construct(
        public readonly int $matched,
        /**
         * The newest few, to check by eye.
         *
         * @var list<Conversation>
         */
        public readonly array $sample,
        /** The count stopped at the scan limit, so there may be more. */
        public readonly bool $capped,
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
            matched: Wire::int($data['matched'] ?? null),
            sample: Wire::list($data['sample'] ?? null, static fn (mixed $value) => Conversation::fromArray(Wire::object($value))),
            capped: Wire::bool($data['capped'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'matched' => $this->matched,
            'sample' => $this->sample,
            'capped' => $this->capped,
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
