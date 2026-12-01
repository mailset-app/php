<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** ThreadPage, as Mailset answers it. */
final class ThreadPage implements \JsonSerializable
{
    public function __construct(
        /**
         * One page of conversations, newest first.
         *
         * @var list<Conversation>
         */
        public readonly array $threads,
        /** Pass back as `before` for the next page. Null at the end. */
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
            threads: Wire::list($data['threads'] ?? null, static fn (mixed $value) => Conversation::fromArray(Wire::object($value))),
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
            'threads' => $this->threads,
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
