<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** AiStatus, as Mailset answers it. */
final class AiStatus implements \JsonSerializable
{
    public function __construct(
        /** Whether Mailset’s own key is there to run AI on. */
        public readonly bool $configured,
        /** What each org may spend a day on Mailset’s key. */
        public readonly AiStatusLimits $limits,
        /**
         * Today on Mailset’s key, per org.
         *
         * @var list<AiStatusTodayItem>
         */
        public readonly array $today,
        /**
         * The most pressing banner among this person’s orgs: a failing key
         * first.
         */
        public readonly AiStatusBanner|string|null $banner,
        /**
         * Each org you’re in, and what runs its AI.
         *
         * @var list<AiOrgState>
         */
        public readonly array $orgs,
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
            configured: Wire::bool($data['configured'] ?? null),
            limits: AiStatusLimits::fromArray(Wire::object($data['limits'] ?? null)),
            today: Wire::list($data['today'] ?? null, static fn (mixed $value) => AiStatusTodayItem::fromArray(Wire::object($value))),
            banner: isset($data['banner']) ? Wire::enum(AiStatusBanner::class, $data['banner']) : null,
            orgs: Wire::list($data['orgs'] ?? null, static fn (mixed $value) => AiOrgState::fromArray(Wire::object($value))),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'configured' => $this->configured,
            'limits' => $this->limits,
            'today' => $this->today,
            'banner' => $this->banner,
            'orgs' => $this->orgs,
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
