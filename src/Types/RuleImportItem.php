<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** RuleImportItem, as Mailset answers it. */
final class RuleImportItem implements \JsonSerializable
{
    public function __construct(
        /** The filter in the file’s own words: `from:a subject:b`. */
        public readonly string $filter,
        /** Null when it wasn’t imported. */
        public readonly ?string $rule,
        /**
         * Why it, or a part of it, was left out.
         *
         * @var list<string>
         */
        public readonly array $notes,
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
            filter: Wire::string($data['filter'] ?? null),
            rule: isset($data['rule']) ? Wire::string($data['rule']) : null,
            notes: Wire::list($data['notes'] ?? null, Wire::string(...)),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'filter' => $this->filter,
            'rule' => $this->rule,
            'notes' => $this->notes,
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
