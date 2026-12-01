<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** RuleConditions, as Mailset answers it. */
final class RuleConditions implements \JsonSerializable
{
    public function __construct(
        /** Mail from this sender. */
        public readonly ?string $from = null,
        /** Mail sent to this address. */
        public readonly ?string $to = null,
        /** Words in the subject. */
        public readonly ?string $subject = null,
        /** Words anywhere in it. */
        public readonly ?string $hasWords = null,
        /** Words it must not have. */
        public readonly ?string $doesntHave = null,
        /** It carries a file. */
        public readonly ?bool $hasAttachment = null,
        /** Larger than this many bytes. */
        public readonly ?int $larger = null,
        /** Smaller than this many bytes. */
        public readonly ?int $smaller = null,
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
            from: isset($data['from']) ? Wire::string($data['from']) : null,
            to: isset($data['to']) ? Wire::string($data['to']) : null,
            subject: isset($data['subject']) ? Wire::string($data['subject']) : null,
            hasWords: isset($data['hasWords']) ? Wire::string($data['hasWords']) : null,
            doesntHave: isset($data['doesntHave']) ? Wire::string($data['doesntHave']) : null,
            hasAttachment: isset($data['hasAttachment']) ? Wire::bool($data['hasAttachment']) : null,
            larger: isset($data['larger']) ? Wire::int($data['larger']) : null,
            smaller: isset($data['smaller']) ? Wire::int($data['smaller']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [];
        if ($this->from !== null) {
            $out['from'] = $this->from;
        }
        if ($this->to !== null) {
            $out['to'] = $this->to;
        }
        if ($this->subject !== null) {
            $out['subject'] = $this->subject;
        }
        if ($this->hasWords !== null) {
            $out['hasWords'] = $this->hasWords;
        }
        if ($this->doesntHave !== null) {
            $out['doesntHave'] = $this->doesntHave;
        }
        if ($this->hasAttachment !== null) {
            $out['hasAttachment'] = $this->hasAttachment;
        }
        if ($this->larger !== null) {
            $out['larger'] = $this->larger;
        }
        if ($this->smaller !== null) {
            $out['smaller'] = $this->smaller;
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
