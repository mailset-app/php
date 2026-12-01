<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** AiMeter, as Mailset answers it. */
final class AiMeter implements \JsonSerializable
{
    public function __construct(
        /** The chat message’s own record; null for every other job. */
        public readonly ?string $id,
        public readonly string $model,
        /** Whose key paid: an org’s own key is worth nothing to Mailset. */
        public readonly AiMeterSource|string $source,
        public readonly AiMeterTokens $tokens,
        /** At Mailset’s price list on its key; zero on the org’s own. */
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
            id: isset($data['id']) ? Wire::string($data['id']) : null,
            model: Wire::string($data['model'] ?? null),
            source: Wire::enum(AiMeterSource::class, $data['source'] ?? null),
            tokens: AiMeterTokens::fromArray(Wire::object($data['tokens'] ?? null)),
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
            'id' => $this->id,
            'model' => $this->model,
            'source' => $this->source,
            'tokens' => $this->tokens,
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
