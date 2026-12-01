<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** DomainConnectLink, as Mailset answers it. */
final class DomainConnectLink implements \JsonSerializable
{
    public function __construct(
        /**
         * Which of Mailset’s templates the page applies: `mail`, `sending`,
         * `tracking`, `park` or `logo`.
         */
        public readonly DomainConnectService|string $service,
        /** The DNS host’s page where the domain’s owner approves the records. */
        public readonly string $url,
        /**
         * What the page adds, as `domains check` lists them.
         *
         * @var list<DomainConnectRecord>
         */
        public readonly array $records,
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
            service: Wire::enum(DomainConnectService::class, $data['service'] ?? null),
            url: Wire::string($data['url'] ?? null),
            records: Wire::list($data['records'] ?? null, static fn (mixed $value) => DomainConnectRecord::fromArray(Wire::object($value))),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'service' => $this->service,
            'url' => $this->url,
            'records' => $this->records,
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
