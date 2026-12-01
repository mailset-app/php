<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Unsubscribe, as Mailset answers it. */
final class Unsubscribe implements \JsonSerializable
{
    public function __construct(
        /** The address that unsubscribed, in lowercase. */
        public readonly string $address,
        /** When, in milliseconds since 1970. */
        public readonly int $at,
        /**
         * The app key whose mail the link was in, by the name it was approved
         * with. Null when a person sent that mail.
         */
        public readonly ?string $app,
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
            address: Wire::string($data['address'] ?? null),
            at: Wire::int($data['at'] ?? null),
            app: isset($data['app']) ? Wire::string($data['app']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'address' => $this->address,
            'at' => $this->at,
            'app' => $this->app,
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
