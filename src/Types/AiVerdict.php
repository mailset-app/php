<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** AiVerdict, as Mailset answers it. */
final class AiVerdict implements \JsonSerializable
{
    public function __construct(
        public readonly InboxTabName|string $tab,
        public readonly bool $needsReply,
        public readonly ?PhishingWarning $phishing,
        public readonly AiReason|string|null $reason,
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
            tab: Wire::enum(InboxTabName::class, $data['tab'] ?? null),
            needsReply: Wire::bool($data['needsReply'] ?? null),
            phishing: isset($data['phishing']) ? PhishingWarning::fromArray(Wire::object($data['phishing'])) : null,
            reason: isset($data['reason']) ? Wire::enum(AiReason::class, $data['reason']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'tab' => $this->tab,
            'needsReply' => $this->needsReply,
            'phishing' => $this->phishing,
            'reason' => $this->reason,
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
