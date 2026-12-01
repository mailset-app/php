<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** The org’s hook, or null when it has none. */
final class HookStatusHook implements \JsonSerializable
{
    public function __construct(
        /** Where events go. */
        public readonly string $url,
        /** When the hook was set, in milliseconds since 1970. */
        public readonly int $setAt,
        /** Events still to hand over. */
        public readonly int $waiting,
        /** Why the oldest waiting batch hasn’t gone, when one failed. */
        public readonly ?string $lastError,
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
            setAt: Wire::int($data['setAt'] ?? null),
            waiting: Wire::int($data['waiting'] ?? null),
            lastError: isset($data['lastError']) ? Wire::string($data['lastError']) : null,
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
            'setAt' => $this->setAt,
            'waiting' => $this->waiting,
            'lastError' => $this->lastError,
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
