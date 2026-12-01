<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** DomainApplied, as Mailset answers it. */
final class DomainApplied implements \JsonSerializable
{
    public function __construct(
        /**
         * @var list<string>
         */
        public readonly array $applied,
        /**
         * DKIM keys deleted by --only-mailset: other senders that could sign
         * as the domain. When Mailset leaves it out (a server from before it),
         * it reads as [].
         *
         * @var list<string>
         */
        public readonly array $removed,
        public readonly Domain $domain,
        /**
         * Records old providers left, and what `--drop-leftovers` did with
         * each.
         */
        public readonly ?AppliedLeftovers $leftovers = null,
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
            applied: Wire::list($data['applied'] ?? null, Wire::string(...)),
            removed: isset($data['removed']) ? Wire::list($data['removed'], Wire::string(...)) : [],
            domain: Domain::fromArray(Wire::object($data['domain'] ?? null)),
            leftovers: isset($data['leftovers']) ? AppliedLeftovers::fromArray(Wire::object($data['leftovers'])) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'applied' => $this->applied,
            'removed' => $this->removed,
            'domain' => $this->domain,
        ];
        if ($this->leftovers !== null) {
            $out['leftovers'] = $this->leftovers;
        }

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
