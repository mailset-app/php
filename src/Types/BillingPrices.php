<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** BillingPrices, as Mailset answers it. */
final class BillingPrices implements \JsonSerializable
{
    public function __construct(
        public readonly string $currency,
        public readonly int $baseMonthlyCents,
        public readonly int $baseYearlyCents,
        public readonly int $teamMonthlyCents,
        public readonly int $teamYearlyCents,
        /**
         * Members (people who sign in) each plan includes. Mailboxes are
         * unlimited.
         */
        public readonly int $baseMembers,
        public readonly int $teamMembers,
        public readonly int $trialMembers,
        /** Each member past them: a seat on the subscription. */
        public readonly int $baseSeatMonthlyCents,
        public readonly int $baseSeatYearlyCents,
        public readonly int $teamSeatMonthlyCents,
        public readonly int $teamSeatYearlyCents,
        /** Every plan’s monthly allowances. */
        public readonly float $storageGb,
        public readonly int $emailAllowance,
        public readonly int $aiCreditCents,
        /** What draws from the balance past them. */
        public readonly int $emailsPer1000Cents,
        public readonly float $storageGbMonthCents,
        /** Top-ups: the least one can be, and the defaults an owner can change. */
        public readonly int $topupMinCents,
        public readonly int $topupThresholdCents,
        public readonly int $topupAmountCents,
        public readonly int $topupCeilingCents,
        /**
         * How far storage may take the balance below zero before it stops
         * drawing.
         */
        public readonly int $overdraftCents,
        /** How long a credit lasts. */
        public readonly int $creditMonths,
        /**
         * After a plan ends unpaid: new mail to the org is refused from this
         * many days on, and its mail and files are deleted at the second.
         */
        public readonly int $endedReceiveDays,
        public readonly int $endedDeleteDays,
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
            currency: Wire::string($data['currency'] ?? null),
            baseMonthlyCents: Wire::int($data['baseMonthlyCents'] ?? null),
            baseYearlyCents: Wire::int($data['baseYearlyCents'] ?? null),
            teamMonthlyCents: Wire::int($data['teamMonthlyCents'] ?? null),
            teamYearlyCents: Wire::int($data['teamYearlyCents'] ?? null),
            baseMembers: Wire::int($data['baseMembers'] ?? null),
            teamMembers: Wire::int($data['teamMembers'] ?? null),
            trialMembers: Wire::int($data['trialMembers'] ?? null),
            baseSeatMonthlyCents: Wire::int($data['baseSeatMonthlyCents'] ?? null),
            baseSeatYearlyCents: Wire::int($data['baseSeatYearlyCents'] ?? null),
            teamSeatMonthlyCents: Wire::int($data['teamSeatMonthlyCents'] ?? null),
            teamSeatYearlyCents: Wire::int($data['teamSeatYearlyCents'] ?? null),
            storageGb: Wire::float($data['storageGb'] ?? null),
            emailAllowance: Wire::int($data['emailAllowance'] ?? null),
            aiCreditCents: Wire::int($data['aiCreditCents'] ?? null),
            emailsPer1000Cents: Wire::int($data['emailsPer1000Cents'] ?? null),
            storageGbMonthCents: Wire::float($data['storageGbMonthCents'] ?? null),
            topupMinCents: Wire::int($data['topupMinCents'] ?? null),
            topupThresholdCents: Wire::int($data['topupThresholdCents'] ?? null),
            topupAmountCents: Wire::int($data['topupAmountCents'] ?? null),
            topupCeilingCents: Wire::int($data['topupCeilingCents'] ?? null),
            overdraftCents: Wire::int($data['overdraftCents'] ?? null),
            creditMonths: Wire::int($data['creditMonths'] ?? null),
            endedReceiveDays: Wire::int($data['endedReceiveDays'] ?? null),
            endedDeleteDays: Wire::int($data['endedDeleteDays'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'currency' => $this->currency,
            'baseMonthlyCents' => $this->baseMonthlyCents,
            'baseYearlyCents' => $this->baseYearlyCents,
            'teamMonthlyCents' => $this->teamMonthlyCents,
            'teamYearlyCents' => $this->teamYearlyCents,
            'baseMembers' => $this->baseMembers,
            'teamMembers' => $this->teamMembers,
            'trialMembers' => $this->trialMembers,
            'baseSeatMonthlyCents' => $this->baseSeatMonthlyCents,
            'baseSeatYearlyCents' => $this->baseSeatYearlyCents,
            'teamSeatMonthlyCents' => $this->teamSeatMonthlyCents,
            'teamSeatYearlyCents' => $this->teamSeatYearlyCents,
            'storageGb' => $this->storageGb,
            'emailAllowance' => $this->emailAllowance,
            'aiCreditCents' => $this->aiCreditCents,
            'emailsPer1000Cents' => $this->emailsPer1000Cents,
            'storageGbMonthCents' => $this->storageGbMonthCents,
            'topupMinCents' => $this->topupMinCents,
            'topupThresholdCents' => $this->topupThresholdCents,
            'topupAmountCents' => $this->topupAmountCents,
            'topupCeilingCents' => $this->topupCeilingCents,
            'overdraftCents' => $this->overdraftCents,
            'creditMonths' => $this->creditMonths,
            'endedReceiveDays' => $this->endedReceiveDays,
            'endedDeleteDays' => $this->endedDeleteDays,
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
