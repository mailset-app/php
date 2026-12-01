<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Scheduled, as Mailset answers it. */
final class Scheduled implements \JsonSerializable
{
    public function __construct(
        /** The id to cancel it or send it now by. */
        public readonly string $id,
        /** The mailbox it goes out from. */
        public readonly string $mailbox,
        /** Its From address. */
        public readonly string $from,
        /**
         * Who it goes to.
         *
         * @var list<string>
         */
        public readonly array $to,
        /** Its subject. */
        public readonly string $subject,
        /** The start of its text. */
        public readonly string $snippet,
        /** When it goes out, in milliseconds since 1970. */
        public readonly int $sendAt,
        /** Cancelling puts it back in Drafts. */
        public readonly bool $hasDraft,
        /**
         * Why it hasn’t gone yet when its time has come, such as a sending
         * limit. It goes out at `sendAt`.
         */
        public readonly ?string $held = null,
        /**
         * True when what holds it is one of the plan’s sending limits, which
         * Mailset support can raise.
         */
        public readonly ?bool $raisable = null,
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
            id: Wire::string($data['id'] ?? null),
            mailbox: Wire::string($data['mailbox'] ?? null),
            from: Wire::string($data['from'] ?? null),
            to: Wire::list($data['to'] ?? null, Wire::string(...)),
            subject: Wire::string($data['subject'] ?? null),
            snippet: Wire::string($data['snippet'] ?? null),
            sendAt: Wire::int($data['sendAt'] ?? null),
            hasDraft: Wire::bool($data['hasDraft'] ?? null),
            held: isset($data['held']) ? Wire::string($data['held']) : null,
            raisable: isset($data['raisable']) ? Wire::bool($data['raisable']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'id' => $this->id,
            'mailbox' => $this->mailbox,
            'from' => $this->from,
            'to' => $this->to,
            'subject' => $this->subject,
            'snippet' => $this->snippet,
            'sendAt' => $this->sendAt,
            'hasDraft' => $this->hasDraft,
        ];
        if ($this->held !== null) {
            $out['held'] = $this->held;
        }
        if ($this->raisable !== null) {
            $out['raisable'] = $this->raisable;
        }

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
