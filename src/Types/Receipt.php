<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Receipt, as Mailset answers it. */
final class Receipt implements \JsonSerializable
{
    public function __construct(
        /** Mailset’s id for this send. */
        public readonly string $id,
        /**
         * When it goes out, in milliseconds since 1970: the time asked, or
         * later when a limit holds it.
         */
        public readonly int $sendAt,
        /**
         * `sent`: it went, or every recipient was skipped and nothing is left
         * to do. `queued`: Mailset holds it and sends it at `sendAt`.
         */
        public readonly ReceiptState|string $state,
        /** The id its message will have in the conversation once it goes. */
        public readonly ?string $messageId = null,
        /**
         * Why it waits past the time asked: a sending limit that clears by
         * waiting.
         */
        public readonly ?string $held = null,
        /**
         * True when what holds it is one of the plan’s sending limits, which
         * Mailset support can raise.
         */
        public readonly ?bool $raisable = null,
        /**
         * Recipients Mailset left out. They never get it, the others do, and
         * there is nothing to retry. Absent when nobody was skipped.
         *
         * @var list<SkippedRecipient>|null
         */
        public readonly ?array $skipped = null,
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
            sendAt: Wire::int($data['sendAt'] ?? null),
            state: Wire::enum(ReceiptState::class, $data['state'] ?? null),
            messageId: isset($data['messageId']) ? Wire::string($data['messageId']) : null,
            held: isset($data['held']) ? Wire::string($data['held']) : null,
            raisable: isset($data['raisable']) ? Wire::bool($data['raisable']) : null,
            skipped: isset($data['skipped']) ? Wire::list($data['skipped'], static fn (mixed $value) => SkippedRecipient::fromArray(Wire::object($value))) : null,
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
            'sendAt' => $this->sendAt,
            'state' => $this->state,
        ];
        if ($this->messageId !== null) {
            $out['messageId'] = $this->messageId;
        }
        if ($this->held !== null) {
            $out['held'] = $this->held;
        }
        if ($this->raisable !== null) {
            $out['raisable'] = $this->raisable;
        }
        if ($this->skipped !== null) {
            $out['skipped'] = $this->skipped;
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
