<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Rule, as Mailset answers it. */
final class Rule implements \JsonSerializable
{
    public function __construct(
        /** The rule’s id. */
        public readonly string $id,
        /** The mailbox it runs on. */
        public readonly string $mailbox,
        /** The rule’s name. */
        public readonly string $name,
        /** What mail it matches. Every part has to hold. */
        public readonly RuleConditions $conditions,
        /** What it does to that mail. */
        public readonly RuleActions $actions,
        /** The rule in one line, in the operators it’s written in. */
        public readonly string $summary,
        /** Conversations it has matched or changed. */
        public readonly int $matched,
        /** Its latest run over existing mail, if it has had one. */
        public readonly ?RuleRun $run,
        /** It forwards, and forwarding isn’t on here yet. */
        public readonly bool $forwardWaiting,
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
            id: Wire::string($data['id'] ?? null),
            mailbox: Wire::string($data['mailbox'] ?? null),
            name: Wire::string($data['name'] ?? null),
            conditions: RuleConditions::fromArray(Wire::object($data['conditions'] ?? null)),
            actions: RuleActions::fromArray(Wire::object($data['actions'] ?? null)),
            summary: Wire::string($data['summary'] ?? null),
            matched: Wire::int($data['matched'] ?? null),
            run: isset($data['run']) ? RuleRun::fromArray(Wire::object($data['run'])) : null,
            forwardWaiting: Wire::bool($data['forwardWaiting'] ?? null),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'id' => $this->id,
            'mailbox' => $this->mailbox,
            'name' => $this->name,
            'conditions' => $this->conditions,
            'actions' => $this->actions,
            'summary' => $this->summary,
            'matched' => $this->matched,
            'run' => $this->run,
            'forwardWaiting' => $this->forwardWaiting,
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
