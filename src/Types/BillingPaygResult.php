<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** BillingPaygResult, as Mailset answers it. */
final class BillingPaygResult implements \JsonSerializable
{
    public function __construct(
        /** The org’s billing as it is now. */
        public readonly Billing $billing,
        /**
         * With no card saved yet: the first top-up’s checkout link. Null
         * otherwise.
         */
        public readonly ?string $url,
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
            billing: Billing::fromArray(Wire::object($data['billing'] ?? null)),
            url: isset($data['url']) ? Wire::string($data['url']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'billing' => $this->billing,
            'url' => $this->url,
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
