<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** SendingStatus, as Mailset answers it. */
final class SendingStatus implements \JsonSerializable
{
    public function __construct(
        /**
         * How far the org may send: `no_card` (only to its own domains),
         * `trial` or `paid`. `limits` has the numbers.
         */
        public readonly SendingTier|string $tier,
        /** The limits its tier sets. */
        public readonly TierLimits $limits,
        /** Recipients outside the org in the last 24 hours. */
        public readonly int $externalToday,
        /** Recipients outside the org, ever. */
        public readonly int $externalTotal,
        /**
         * What its campaigns may send outside the org in 24 hours: the day’s
         * cap less the room kept for people’s mail. Null: no cap.
         */
        public readonly ?int $campaignsPerDay,
        /**
         * Campaign recipients outside the org in the last 24 hours, counted in
         * `externalToday` too.
         */
        public readonly int $campaignsToday,
        /** Set when this org’s mail is stopped. Only Mailset support ends it. */
        public readonly ?SendingPause $paused,
        /**
         * Set while Mailset is holding mail from new and smaller accounts for
         * now, to protect delivery for everyone.
         */
        public readonly ?string $held,
        /**
         * Mailboxes whose own brake stopped the mail people write from them.
         * An owner or admin resumes each with `mailboxes resume`.
         *
         * @var list<PausedMailbox>
         */
        public readonly array $pausedMailboxes,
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
            tier: Wire::enum(SendingTier::class, $data['tier'] ?? null),
            limits: TierLimits::fromArray(Wire::object($data['limits'] ?? null)),
            externalToday: Wire::int($data['externalToday'] ?? null),
            externalTotal: Wire::int($data['externalTotal'] ?? null),
            campaignsPerDay: isset($data['campaignsPerDay']) ? Wire::int($data['campaignsPerDay']) : null,
            campaignsToday: Wire::int($data['campaignsToday'] ?? null),
            paused: isset($data['paused']) ? SendingPause::fromArray(Wire::object($data['paused'])) : null,
            held: isset($data['held']) ? Wire::string($data['held']) : null,
            pausedMailboxes: Wire::list($data['pausedMailboxes'] ?? null, static fn (mixed $value) => PausedMailbox::fromArray(Wire::object($value))),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'tier' => $this->tier,
            'limits' => $this->limits,
            'externalToday' => $this->externalToday,
            'externalTotal' => $this->externalTotal,
            'campaignsPerDay' => $this->campaignsPerDay,
            'campaignsToday' => $this->campaignsToday,
            'paused' => $this->paused,
            'held' => $this->held,
            'pausedMailboxes' => $this->pausedMailboxes,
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
