<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** HookTest, as Mailset answers it. */
final class HookTest implements \JsonSerializable
{
    public function __construct(
        /** Where the test event was posted. */
        public readonly string $url,
        /** Whether the hook answered 2xx. */
        public readonly bool $took,
        /** The hook’s HTTP status, or null when it couldn’t be reached. */
        public readonly ?int $status,
        /** Why the post wasn’t taken, in a few words, or null. */
        public readonly ?string $error,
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
            url: Wire::string($data['url'] ?? null),
            took: Wire::bool($data['took'] ?? null),
            status: isset($data['status']) ? Wire::int($data['status']) : null,
            error: isset($data['error']) ? Wire::string($data['error']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'url' => $this->url,
            'took' => $this->took,
            'status' => $this->status,
            'error' => $this->error,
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
