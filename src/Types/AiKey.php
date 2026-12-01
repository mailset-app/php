<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** AiKey, as Mailset answers it. */
final class AiKey implements \JsonSerializable
{
    public function __construct(
        /** Whose key it is. */
        public readonly AiProvider|string $provider,
        /** The key’s last four characters. The rest is never shown. */
        public readonly string $last4,
        /**
         * failing: the provider refused it, and the org’s AI is paused until
         * it’s fixed.
         */
        public readonly AiKeyState|string $state,
        /**
         * Why the key stopped working: `invalid`, or `no_credit` left on it.
         * Null while it works.
         */
        public readonly AiKeyFailure|string|null $failure,
        /** What went wrong and what to do, in words. Null while it works. */
        public readonly ?string $problem,
        /** When the key was saved, in ms since the epoch. */
        public readonly int $addedAt,
        /** When it was last tried, in ms since the epoch. */
        public readonly int $checkedAt,
        /** Until when the provider asked to slow down; null when it hasn’t. */
        public readonly ?int $limitedUntil,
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
            provider: Wire::enum(AiProvider::class, $data['provider'] ?? null),
            last4: Wire::string($data['last4'] ?? null),
            state: Wire::enum(AiKeyState::class, $data['state'] ?? null),
            failure: isset($data['failure']) ? Wire::enum(AiKeyFailure::class, $data['failure']) : null,
            problem: isset($data['problem']) ? Wire::string($data['problem']) : null,
            addedAt: Wire::int($data['addedAt'] ?? null),
            checkedAt: Wire::int($data['checkedAt'] ?? null),
            limitedUntil: isset($data['limitedUntil']) ? Wire::int($data['limitedUntil']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'provider' => $this->provider,
            'last4' => $this->last4,
            'state' => $this->state,
            'failure' => $this->failure,
            'problem' => $this->problem,
            'addedAt' => $this->addedAt,
            'checkedAt' => $this->checkedAt,
            'limitedUntil' => $this->limitedUntil,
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
