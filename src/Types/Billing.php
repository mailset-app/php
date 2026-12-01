<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Billing, as Mailset answers it. */
final class Billing implements \JsonSerializable
{
    public function __construct(
        /** The org’s plan: `trial`, `base` or `team`. */
        public readonly Plan|string $plan,
        /**
         * The plan’s terms were arranged with Mailset, not taken from the
         * price list: no list price applies, and nothing here upgrades,
         * switches or cancels it. When Mailset leaves it out (a server from
         * before it), it reads as false.
         */
        public readonly bool $arranged,
        /** How Base is billed. Null on other plans. */
        public readonly MemberPlanSeatFreedInterval|string|null $interval,
        /** Whether use past the plan’s allowances draws from the balance. */
        public readonly bool $payAsYouGo,
        /** The subscription’s state: `active`, `past_due` or `canceled`. */
        public readonly BillingStatus|string $status,
        /** When the trial ends, in ms since the epoch. Null outside a trial. */
        public readonly ?int $trialEndsAt,
        /** Whole days left, counted up. Null outside a live trial. */
        public readonly ?int $trialDaysLeft,
        /**
         * The trial ended, or the subscription was canceled, and nothing
         * replaced it.
         */
        public readonly bool $ended,
        /**
         * What happens after the plan ended. Null while the plan is live, and
         * on a plan arranged with Mailset.
         */
        public readonly ?AfterEnd $afterEnd,
        /** Whether the org may use Mailset’s AI, and why not when it may not. */
        public readonly MailsetAiState|string $mailsetAi,
        /** How far the org may send. `sending status` has the limits. */
        public readonly SendingTier|string $tier,
        /** The people who sign in, against what the plan includes. */
        public readonly Members $members,
        /**
         * A plan that would cost less for these members, with what it costs a
         * month.
         */
        public readonly ?BillingCheaper $cheaper,
        /** This month’s use against the plan’s allowances. */
        public readonly BillingUsage $usage,
        /** The prepaid balance and auto top-up. */
        public readonly Balance $balance,
        /**
         * Whether card payments are available, so Upgrade, Add credit and
         * Manage billing work.
         */
        public readonly bool $available,
        /** The org has a paid subscription. */
        public readonly bool $subscribed,
        /** What plans and extra use cost. Null where nothing is charged. */
        public readonly ?BillingPrices $prices,
        /**
         * The launch offer this org can still subscribe with. Null: none, or
         * it’s used.
         */
        public readonly ?OfferHold $offer,
        /**
         * When the subscription renews, in ms since the epoch: its period’s
         * end. Null with none. When Mailset leaves it out (a server from
         * before it), it reads as null.
         */
        public readonly ?int $renewsAt,
        /**
         * The plan is set to end then, at its period’s end. Null: it renews.
         * When Mailset leaves it out (a server from before it), it reads as
         * null.
         */
        public readonly ?int $cancelAt,
        /**
         * When a failed payment is tried again, in ms since the epoch. Null:
         * none planned. When Mailset leaves it out (a server from before it),
         * it reads as null.
         */
        public readonly ?int $paymentRetryAt,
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
            plan: Wire::enum(Plan::class, $data['plan'] ?? null),
            arranged: isset($data['arranged']) ? Wire::bool($data['arranged']) : Wire::bool(false),
            interval: isset($data['interval']) ? Wire::enum(MemberPlanSeatFreedInterval::class, $data['interval']) : null,
            payAsYouGo: Wire::bool($data['payAsYouGo'] ?? null),
            status: Wire::enum(BillingStatus::class, $data['status'] ?? null),
            trialEndsAt: isset($data['trialEndsAt']) ? Wire::int($data['trialEndsAt']) : null,
            trialDaysLeft: isset($data['trialDaysLeft']) ? Wire::int($data['trialDaysLeft']) : null,
            ended: Wire::bool($data['ended'] ?? null),
            afterEnd: isset($data['afterEnd']) ? AfterEnd::fromArray(Wire::object($data['afterEnd'])) : null,
            mailsetAi: Wire::enum(MailsetAiState::class, $data['mailsetAi'] ?? null),
            tier: Wire::enum(SendingTier::class, $data['tier'] ?? null),
            members: Members::fromArray(Wire::object($data['members'] ?? null)),
            cheaper: isset($data['cheaper']) ? BillingCheaper::fromArray(Wire::object($data['cheaper'])) : null,
            usage: BillingUsage::fromArray(Wire::object($data['usage'] ?? null)),
            balance: Balance::fromArray(Wire::object($data['balance'] ?? null)),
            available: Wire::bool($data['available'] ?? null),
            subscribed: Wire::bool($data['subscribed'] ?? null),
            prices: isset($data['prices']) ? BillingPrices::fromArray(Wire::object($data['prices'])) : null,
            offer: isset($data['offer']) ? OfferHold::fromArray(Wire::object($data['offer'])) : null,
            renewsAt: isset($data['renewsAt']) ? Wire::int($data['renewsAt']) : null,
            cancelAt: isset($data['cancelAt']) ? Wire::int($data['cancelAt']) : null,
            paymentRetryAt: isset($data['paymentRetryAt']) ? Wire::int($data['paymentRetryAt']) : null,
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
            'arranged' => $this->arranged,
            'interval' => $this->interval,
            'payAsYouGo' => $this->payAsYouGo,
            'status' => $this->status,
            'trialEndsAt' => $this->trialEndsAt,
            'trialDaysLeft' => $this->trialDaysLeft,
            'ended' => $this->ended,
            'afterEnd' => $this->afterEnd,
            'mailsetAi' => $this->mailsetAi,
            'tier' => $this->tier,
            'members' => $this->members,
            'cheaper' => $this->cheaper,
            'usage' => $this->usage,
            'balance' => $this->balance,
            'available' => $this->available,
            'subscribed' => $this->subscribed,
            'prices' => $this->prices,
            'offer' => $this->offer,
            'renewsAt' => $this->renewsAt,
            'cancelAt' => $this->cancelAt,
            'paymentRetryAt' => $this->paymentRetryAt,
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
