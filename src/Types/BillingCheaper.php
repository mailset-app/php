<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** A plan that would cost less for these members, with what it costs a month. */
final class BillingCheaper implements \JsonSerializable
{
    public function __construct(
        public readonly PaidPlan|string $plan,
        public readonly MemberPlanSeatFreedInterval|string $interval,
        public readonly int $cents,
        public readonly int $currentCents,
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
            plan: Wire::enum(PaidPlan::class, $data['plan'] ?? null),
            interval: Wire::enum(MemberPlanSeatFreedInterval::class, $data['interval'] ?? null),
            cents: Wire::int($data['cents'] ?? null),
            currentCents: Wire::int($data['currentCents'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'plan' => $this->plan,
            'interval' => $this->interval,
            'cents' => $this->cents,
            'currentCents' => $this->currentCents,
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
