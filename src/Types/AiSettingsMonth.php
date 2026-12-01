<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** This month so far. */
final class AiSettingsMonth implements \JsonSerializable
{
    public function __construct(
        /** The month’s AI credit on Mailset’s key, and what was used of it. */
        public readonly AiCredit $credit,
        /**
         * On the org’s own key, at the provider’s list prices. Mailset never
         * bills it.
         */
        public readonly AiSettingsMonthOwn $own,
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
            credit: AiCredit::fromArray(Wire::object($data['credit'] ?? null)),
            own: AiSettingsMonthOwn::fromArray(Wire::object($data['own'] ?? null)),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'credit' => $this->credit,
            'own' => $this->own,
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
