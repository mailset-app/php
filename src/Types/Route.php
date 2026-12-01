<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Route, as Mailset answers it. */
final class Route implements \JsonSerializable
{
    public function __construct(
        /** The domain whose mail goes to the hook. */
        public readonly string $domain,
        /** The hook’s URL: each message is POSTed there. */
        public readonly string $url,
        /**
         * Where its MX stands: `ok` points at Mailset, `missing` has none,
         * `elsewhere` points somewhere else.
         */
        public readonly RouteMxState|string $mx,
        /**
         * What its MX answered at the last check, when it doesn’t point at
         * Mailset.
         *
         * @var list<string>
         */
        public readonly array $mxFound,
        /** Messages waiting for the hook. */
        public readonly int $waiting,
        /** Messages the hook took in the last day. */
        public readonly int $delivered,
        /** Messages Mailset gave up on in the last day. */
        public readonly int $failed,
        /** Why the last try failed, while one is waiting. */
        public readonly ?string $lastError,
        /** When the route was added, in ms since the epoch. */
        public readonly int $createdAt,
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
            domain: Wire::string($data['domain'] ?? null),
            url: Wire::string($data['url'] ?? null),
            mx: Wire::enum(RouteMxState::class, $data['mx'] ?? null),
            mxFound: Wire::list($data['mxFound'] ?? null, Wire::string(...)),
            waiting: Wire::int($data['waiting'] ?? null),
            delivered: Wire::int($data['delivered'] ?? null),
            failed: Wire::int($data['failed'] ?? null),
            lastError: isset($data['lastError']) ? Wire::string($data['lastError']) : null,
            createdAt: Wire::int($data['createdAt'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'domain' => $this->domain,
            'url' => $this->url,
            'mx' => $this->mx,
            'mxFound' => $this->mxFound,
            'waiting' => $this->waiting,
            'delivered' => $this->delivered,
            'failed' => $this->failed,
            'lastError' => $this->lastError,
            'createdAt' => $this->createdAt,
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
