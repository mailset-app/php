<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** RouteWithSecret, as Mailset answers it. */
final class RouteWithSecret implements \JsonSerializable
{
    public function __construct(
        /** The route as it is now. */
        public readonly Route $route,
        /**
         * The signing secret, shown this once. Keep it where the hook can read
         * it.
         */
        public readonly string $secret,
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
            route: Route::fromArray(Wire::object($data['route'] ?? null)),
            secret: Wire::string($data['secret'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'route' => $this->route,
            'secret' => $this->secret,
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
