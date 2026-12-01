<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** OtherContactPage, as Mailset answers it. */
final class OtherContactPage implements \JsonSerializable
{
    public function __construct(
        /**
         * @var list<OtherContact>
         */
        public readonly array $people,
        public readonly ?string $next,
        public readonly int $total,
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
            people: Wire::list($data['people'] ?? null, static fn (mixed $value) => OtherContact::fromArray(Wire::object($value))),
            next: isset($data['next']) ? Wire::string($data['next']) : null,
            total: Wire::int($data['total'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'people' => $this->people,
            'next' => $this->next,
            'total' => $this->total,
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
