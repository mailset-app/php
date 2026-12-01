<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** UnsubscribePage, as Mailset answers it. */
final class UnsubscribePage implements \JsonSerializable
{
    public function __construct(
        /**
         * Up to 100 opt-outs, newest first.
         *
         * @var list<Unsubscribe>
         */
        public readonly array $unsubscribes,
        /** Pass back as `cursor` for the next page. Null on the last one. */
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
            unsubscribes: Wire::list($data['unsubscribes'] ?? null, static fn (mixed $value) => Unsubscribe::fromArray(Wire::object($value))),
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
            'unsubscribes' => $this->unsubscribes,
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
