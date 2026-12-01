<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** TierLimits, as Mailset answers it. */
final class TierLimits implements \JsonSerializable
{
    public function __construct(
        /** Recipients outside the org, per 24 hours. Null: no limit. */
        public readonly ?int $externalPerDay,
        /** Recipients outside the org, ever. Null: no limit. */
        public readonly ?int $externalTotal,
        /** Recipients per minute. Null: no limit. */
        public readonly ?int $perMinute,
        /** Recipients in one message, at most. */
        public readonly int $perMessage,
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
            externalPerDay: isset($data['externalPerDay']) ? Wire::int($data['externalPerDay']) : null,
            externalTotal: isset($data['externalTotal']) ? Wire::int($data['externalTotal']) : null,
            perMinute: isset($data['perMinute']) ? Wire::int($data['perMinute']) : null,
            perMessage: Wire::int($data['perMessage'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'externalPerDay' => $this->externalPerDay,
            'externalTotal' => $this->externalTotal,
            'perMinute' => $this->perMinute,
            'perMessage' => $this->perMessage,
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
