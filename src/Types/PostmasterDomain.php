<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** PostmasterDomain, as Mailset answers it. */
final class PostmasterDomain implements \JsonSerializable
{
    public function __construct(
        public readonly string $name,
        /**
         * It sends through Mailset: its DKIM and bounce records pass. Gmail’s
         * numbers are shown only then.
         */
        public readonly bool $sending,
        public readonly PostmasterRecord $record,
        /** Null: no Google account connected, or the domain doesn’t send yet. */
        public readonly ?Gmail $gmail,
        /** Why Gmail’s numbers couldn’t be read just now. */
        public readonly ?string $problem,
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
            name: Wire::string($data['name'] ?? null),
            sending: Wire::bool($data['sending'] ?? null),
            record: PostmasterRecord::fromArray(Wire::object($data['record'] ?? null)),
            gmail: isset($data['gmail']) ? Gmail::fromArray(Wire::object($data['gmail'])) : null,
            problem: isset($data['problem']) ? Wire::string($data['problem']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'name' => $this->name,
            'sending' => $this->sending,
            'record' => $this->record,
            'gmail' => $this->gmail,
            'problem' => $this->problem,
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
