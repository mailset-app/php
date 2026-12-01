<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** SendingDomainRouted, as Mailset answers it. */
final class SendingDomainRouted implements \JsonSerializable
{
    public function __construct(
        /** The domain as it is now. */
        public readonly SendingDomain $domain,
        /** The route’s signing secret, shown this once. */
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
            domain: SendingDomain::fromArray(Wire::object($data['domain'] ?? null)),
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
            'domain' => $this->domain,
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
