<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** AiStatusTodayItem, as Mailset answers it. */
final class AiStatusTodayItem implements \JsonSerializable
{
    public function __construct(
        public readonly string $org,
        public readonly int $calls,
        public readonly float $usd,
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
            org: Wire::string($data['org'] ?? null),
            calls: Wire::int($data['calls'] ?? null),
            usd: Wire::float($data['usd'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'org' => $this->org,
            'calls' => $this->calls,
            'usd' => $this->usd,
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
