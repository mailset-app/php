<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** ThreadsUpdateAllResult, as Mailset answers it. */
final class ThreadsUpdateAllResult implements \JsonSerializable
{
    public function __construct(
        /** How many changed in this call. */
        public readonly int $updated,
        /**
         * The list is longer than one call goes: call again with this as
         * `after`. Null once done.
         */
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
            updated: Wire::int($data['updated'] ?? null),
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
            'updated' => $this->updated,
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
