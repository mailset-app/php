<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** ErrorIssue, as Mailset answers it. */
final class ErrorIssue implements \JsonSerializable
{
    public function __construct(
        /**
         * Which input field is wrong: its name, then any keys inside it.
         *
         * @var list<string|int>
         */
        public readonly array $path,
        /** What’s wrong with it, in words. */
        public readonly string $message,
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
            path: Wire::list($data['path'] ?? null, static fn (mixed $value) => is_string($value) ? $value : (is_int($value) ? $value : Wire::string($value))),
            message: Wire::string($data['message'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'path' => $this->path,
            'message' => $this->message,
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
