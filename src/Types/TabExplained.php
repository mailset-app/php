<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** TabExplained, as Mailset answers it. */
final class TabExplained implements \JsonSerializable
{
    public function __construct(
        public readonly InboxTabName|string $tab,
        /**
         * In words: your choice, headers, cached, sender pattern, shared
         * sender, model.
         */
        public readonly string $decidedBy,
        public readonly ?string $why,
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
            tab: Wire::enum(InboxTabName::class, $data['tab'] ?? null),
            decidedBy: Wire::string($data['decidedBy'] ?? null),
            why: isset($data['why']) ? Wire::string($data['why']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'tab' => $this->tab,
            'decidedBy' => $this->decidedBy,
            'why' => $this->why,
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
