<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** AiReport, as Mailset answers it. */
final class AiReport implements \JsonSerializable
{
    public function __construct(
        /**
         * Conversations in your mailboxes by what placed them.
         *
         * @var list<AiReportByLayerItem>
         */
        public readonly array $byLayer,
        public readonly int $threads,
        /** Conversations a model actually had to read to place. */
        public readonly int $reachedModel,
        public readonly float $modelShare,
        /** Model calls paid for, and answers reused instead, in your orgs. */
        public readonly int $calls,
        public readonly int $hits,
        public readonly int $callsAvoided,
        public readonly float $usd,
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
            byLayer: Wire::list($data['byLayer'] ?? null, static fn (mixed $value) => AiReportByLayerItem::fromArray(Wire::object($value))),
            threads: Wire::int($data['threads'] ?? null),
            reachedModel: Wire::int($data['reachedModel'] ?? null),
            modelShare: Wire::float($data['modelShare'] ?? null),
            calls: Wire::int($data['calls'] ?? null),
            hits: Wire::int($data['hits'] ?? null),
            callsAvoided: Wire::int($data['callsAvoided'] ?? null),
            usd: Wire::float($data['usd'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'byLayer' => $this->byLayer,
            'threads' => $this->threads,
            'reachedModel' => $this->reachedModel,
            'modelShare' => $this->modelShare,
            'calls' => $this->calls,
            'hits' => $this->hits,
            'callsAvoided' => $this->callsAvoided,
            'usd' => $this->usd,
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
