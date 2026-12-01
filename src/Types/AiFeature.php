<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** AiFeature, as Mailset answers it. */
final class AiFeature implements \JsonSerializable
{
    public function __construct(
        /** The feature’s id. */
        public readonly AiJob|string $job,
        /** The feature as `ai models set` names it. */
        public readonly string $slug,
        /** The feature’s name. */
        public readonly string $name,
        /** What the feature does, in a sentence. */
        public readonly string $about,
        /** Held for later: nothing calls it yet. */
        public readonly bool $soon,
        /** The org’s pick, which runs on its own key. */
        public readonly string $model,
        /** Mailset’s pick for it. */
        public readonly string $defaultModel,
        /**
         * What runs right now: the default on Mailset’s key. Null while AI is
         * off.
         */
        public readonly ?string $inUse,
        /** Units behind the estimate, over `days`. */
        public readonly float $units,
        /**
         * A month of it at the org’s own volume: at Mailset’s price list on
         * Mailset’s key, at the provider’s list prices on the org’s own.
         */
        public readonly float $usd,
        /**
         * The models it can use.
         *
         * @var list<AiModelOption>
         */
        public readonly array $options,
        /** Set when the model it uses is a costly one for what it does. */
        public readonly ?string $warning,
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
            job: Wire::enum(AiJob::class, $data['job'] ?? null),
            slug: Wire::string($data['slug'] ?? null),
            name: Wire::string($data['name'] ?? null),
            about: Wire::string($data['about'] ?? null),
            soon: Wire::bool($data['soon'] ?? null),
            model: Wire::string($data['model'] ?? null),
            defaultModel: Wire::string($data['defaultModel'] ?? null),
            inUse: isset($data['inUse']) ? Wire::string($data['inUse']) : null,
            units: Wire::float($data['units'] ?? null),
            usd: Wire::float($data['usd'] ?? null),
            options: Wire::list($data['options'] ?? null, static fn (mixed $value) => AiModelOption::fromArray(Wire::object($value))),
            warning: isset($data['warning']) ? Wire::string($data['warning']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'job' => $this->job,
            'slug' => $this->slug,
            'name' => $this->name,
            'about' => $this->about,
            'soon' => $this->soon,
            'model' => $this->model,
            'defaultModel' => $this->defaultModel,
            'inUse' => $this->inUse,
            'units' => $this->units,
            'usd' => $this->usd,
            'options' => $this->options,
            'warning' => $this->warning,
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
