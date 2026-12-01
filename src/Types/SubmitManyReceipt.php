<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** SubmitManyReceipt, as Mailset answers it. */
final class SubmitManyReceipt implements \JsonSerializable
{
    public function __construct(
        /**
         * One answer per message, in the order they came: `ok: true` with its
         * receipt, or `ok: false` with the refusal.
         *
         * @var list<SubmitResult>
         */
        public readonly array $results,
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
            results: Wire::list($data['results'] ?? null, static fn (mixed $value) => SubmitResult::fromArray(Wire::object($value))),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'results' => $this->results,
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
