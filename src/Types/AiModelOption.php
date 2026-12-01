<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** AiModelOption, as Mailset answers it. */
final class AiModelOption implements \JsonSerializable
{
    public function __construct(
        /** The model’s id: what `ai models set --model` takes. */
        public readonly string $model,
        /** The model’s name. */
        public readonly string $name,
        /**
         * A month of this feature on this model on the org’s own key, at the
         * provider’s list prices.
         */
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
            model: Wire::string($data['model'] ?? null),
            name: Wire::string($data['name'] ?? null),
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
            'model' => $this->model,
            'name' => $this->name,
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
