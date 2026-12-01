<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** AiMeterTokens, as Mailset answers it. */
final class AiMeterTokens implements \JsonSerializable
{
    public function __construct(
        public readonly int $input,
        public readonly int $output,
        public readonly int $cacheRead,
        public readonly int $cacheWrite,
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
            input: Wire::int($data['input'] ?? null),
            output: Wire::int($data['output'] ?? null),
            cacheRead: Wire::int($data['cacheRead'] ?? null),
            cacheWrite: Wire::int($data['cacheWrite'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'input' => $this->input,
            'output' => $this->output,
            'cacheRead' => $this->cacheRead,
            'cacheWrite' => $this->cacheWrite,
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
