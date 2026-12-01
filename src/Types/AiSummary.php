<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** AiSummary, as Mailset answers it. */
final class AiSummary implements \JsonSerializable
{
    public function __construct(
        public readonly ?string $text,
        public readonly AiReason|string|null $reason,
        public readonly ?AiMeter $meter = null,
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
            text: isset($data['text']) ? Wire::string($data['text']) : null,
            reason: isset($data['reason']) ? Wire::enum(AiReason::class, $data['reason']) : null,
            meter: isset($data['meter']) ? AiMeter::fromArray(Wire::object($data['meter'])) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'text' => $this->text,
            'reason' => $this->reason,
        ];
        if ($this->meter !== null) {
            $out['meter'] = $this->meter;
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
