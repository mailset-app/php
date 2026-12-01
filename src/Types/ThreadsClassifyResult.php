<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** ThreadsClassifyResult, as Mailset answers it. */
final class ThreadsClassifyResult implements \JsonSerializable
{
    public function __construct(
        /** How many moved. */
        public readonly int $updated,
        /**
         * Who each one is from, so the app can offer to remember it.
         *
         * @var list<string>
         */
        public readonly array $senders,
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
            updated: Wire::int($data['updated'] ?? null),
            senders: Wire::list($data['senders'] ?? null, Wire::string(...)),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'updated' => $this->updated,
            'senders' => $this->senders,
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
