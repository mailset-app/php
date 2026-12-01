<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** MxCertificate, as Mailset answers it. */
final class MxCertificate implements \JsonSerializable
{
    public function __construct(
        public readonly MxCertificateState|string $state,
        /** What’s wrong, in a sentence. Null when nothing is. */
        public readonly ?string $detail,
        public readonly ?int $daysLeft,
        public readonly ?int $checkedAt,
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
            state: Wire::enum(MxCertificateState::class, $data['state'] ?? null),
            detail: isset($data['detail']) ? Wire::string($data['detail']) : null,
            daysLeft: isset($data['daysLeft']) ? Wire::int($data['daysLeft']) : null,
            checkedAt: isset($data['checkedAt']) ? Wire::int($data['checkedAt']) : null,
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
            'detail' => $this->detail,
            'daysLeft' => $this->daysLeft,
            'checkedAt' => $this->checkedAt,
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
