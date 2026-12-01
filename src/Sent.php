<?php

declare(strict_types=1);

namespace Mailset;

/** Mailset took the message: its receipt. */
final class Sent implements \JsonSerializable
{
    /** Always true: a `NotSent` is the other answer. */
    public readonly bool $ok;

    /** The same as `$status`. */
    public readonly string $state;

    /**
     * @param list<Skipped> $skipped
     */
    public function __construct(
        /** Mailset's id for this send. Its events carry it as `message`. */
        public readonly string $id,
        /** The Message-ID header, without its angle brackets. */
        public readonly string $messageId,
        /**
         * `sent`: it went. `queued`: Mailset holds it and sends it at
         * `$sendsAt`, because a sending limit needs time to make room or the
         * provider stumbled. Nothing to do either way.
         *
         * @var 'sent'|'queued'
         */
        public readonly string $status,
        /** When a queued message should go out, in ms since the epoch. */
        public readonly ?int $sendsAt = null,
        /** Why a queued message waits, in words for people. */
        public readonly ?string $reason = null,
        /**
         * Recipients Mailset skipped: they never get it, the others do.
         * Nothing to retry. When it names every recipient, nothing went out,
         * so ask the person for another address. Empty when nobody was.
         *
         * @var list<Skipped>
         */
        public readonly array $skipped = [],
    ) {
        $this->ok = true;
        $this->state = $status;
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): array
    {
        $out = [
            'ok' => true,
            'id' => $this->id,
            'messageId' => $this->messageId,
            'status' => $this->status,
            'state' => $this->state,
        ];
        if ($this->sendsAt !== null) {
            $out['sendsAt'] = $this->sendsAt;
        }
        if ($this->reason !== null) {
            $out['reason'] = $this->reason;
        }
        if ($this->skipped !== []) {
            $out['skipped'] = $this->skipped;
        }

        return $out;
    }
}
