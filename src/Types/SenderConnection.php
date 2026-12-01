<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** SenderConnection, as Mailset answers it. */
final class SenderConnection implements \JsonSerializable
{
    public function __construct(
        public readonly PostmasterConnectionState|string $state,
        /** The Google admin who connected it. */
        public readonly string $account,
        public readonly ?string $reason,
        public readonly int $connectedAt,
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
            state: Wire::enum(PostmasterConnectionState::class, $data['state'] ?? null),
            account: Wire::string($data['account'] ?? null),
            reason: isset($data['reason']) ? Wire::string($data['reason']) : null,
            connectedAt: Wire::int($data['connectedAt'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'state' => $this->state,
            'account' => $this->account,
            'reason' => $this->reason,
            'connectedAt' => $this->connectedAt,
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
