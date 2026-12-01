<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** AiSettings, as Mailset answers it. */
final class AiSettings implements \JsonSerializable
{
    public function __construct(
        /**
         * What the org chose to run AI on. `mailset`: Mailset’s key. `own`:
         * the org’s own key. `off`: no AI.
         */
        public readonly AiSource|string $source,
        /** What calls go to right now. Null when nothing does. */
        public readonly AiOrgStateUsing|string|null $using,
        /** Whether the org’s plan lets it use Mailset’s key. */
        public readonly bool $mailsetAllowed,
        /** Whether Mailset’s own key is there to run AI on. */
        public readonly bool $configured,
        /** What to tell people about the org’s AI right now, if anything. */
        public readonly AiStatusBanner|string|null $banner,
        /** The org’s own key. Null: none saved. */
        public readonly ?AiKey $key,
        /** Whose models the features pick from. */
        public readonly AiProvider|string $provider,
        /**
         * Each AI feature, the model it uses and what a month of it costs.
         *
         * @var list<AiFeature>
         */
        public readonly array $features,
        /**
         * Days of the org’s own volume behind the estimates, at most 30. Zero:
         * none yet.
         */
        public readonly int $days,
        /** This month so far. */
        public readonly AiSettingsMonth $month,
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
            source: Wire::enum(AiSource::class, $data['source'] ?? null),
            using: isset($data['using']) ? Wire::enum(AiOrgStateUsing::class, $data['using']) : null,
            mailsetAllowed: Wire::bool($data['mailsetAllowed'] ?? null),
            configured: Wire::bool($data['configured'] ?? null),
            banner: isset($data['banner']) ? Wire::enum(AiStatusBanner::class, $data['banner']) : null,
            key: isset($data['key']) ? AiKey::fromArray(Wire::object($data['key'])) : null,
            provider: Wire::enum(AiProvider::class, $data['provider'] ?? null),
            features: Wire::list($data['features'] ?? null, static fn (mixed $value) => AiFeature::fromArray(Wire::object($value))),
            days: Wire::int($data['days'] ?? null),
            month: AiSettingsMonth::fromArray(Wire::object($data['month'] ?? null)),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'source' => $this->source,
            'using' => $this->using,
            'mailsetAllowed' => $this->mailsetAllowed,
            'configured' => $this->configured,
            'banner' => $this->banner,
            'key' => $this->key,
            'provider' => $this->provider,
            'features' => $this->features,
            'days' => $this->days,
            'month' => $this->month,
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
