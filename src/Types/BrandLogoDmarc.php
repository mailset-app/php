<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** BrandLogoDmarc, as Mailset answers it. */
final class BrandLogoDmarc implements \JsonSerializable
{
    public function __construct(
        /** Where the policy that counts lives: the registered domain. */
        public readonly string $domain,
        public readonly bool $enforced,
        /**
         * @var list<string>
         */
        public readonly array $problems,
        /**
         * The records to publish: the owner’s own, with only what keeps a logo
         * away changed.
         *
         * @var list<BrandLogoDmarcFix>
         */
        public readonly array $fixes,
        /** What DMARC reports said over their window: the share that passed. */
        public readonly ?int $passed,
        public readonly int $messages,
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
            enforced: Wire::bool($data['enforced'] ?? null),
            problems: Wire::list($data['problems'] ?? null, Wire::string(...)),
            fixes: Wire::list($data['fixes'] ?? null, static fn (mixed $value) => BrandLogoDmarcFix::fromArray(Wire::object($value))),
            passed: isset($data['passed']) ? Wire::int($data['passed']) : null,
            messages: Wire::int($data['messages'] ?? null),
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
            'enforced' => $this->enforced,
            'problems' => $this->problems,
            'fixes' => $this->fixes,
            'passed' => $this->passed,
            'messages' => $this->messages,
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
