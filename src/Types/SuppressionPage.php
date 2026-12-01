<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** SuppressionPage, as Mailset answers it. */
final class SuppressionPage implements \JsonSerializable
{
    public function __construct(
        /**
         * One page of the suppressed addresses.
         *
         * @var list<Suppression>
         */
        public readonly array $suppressions,
        /** Pass it as `cursor` for the next page. Null on the last one. */
        public readonly ?string $next,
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
            suppressions: Wire::list($data['suppressions'] ?? null, static fn (mixed $value) => Suppression::fromArray(Wire::object($value))),
            next: isset($data['next']) ? Wire::string($data['next']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'suppressions' => $this->suppressions,
            'next' => $this->next,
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
