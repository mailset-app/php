<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** TabRule, as Mailset answers it. */
final class TabRule implements \JsonSerializable
{
    public function __construct(
        public readonly string $match,
        public readonly TabRuleKind|string $kind,
        public readonly InboxTabName|string $tab,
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
            match: Wire::string($data['match'] ?? null),
            kind: Wire::enum(TabRuleKind::class, $data['kind'] ?? null),
            tab: Wire::enum(InboxTabName::class, $data['tab'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'match' => $this->match,
            'kind' => $this->kind,
            'tab' => $this->tab,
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
