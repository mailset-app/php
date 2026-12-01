<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Gmail, as Mailset answers it. */
final class Gmail implements \JsonSerializable
{
    public function __construct(
        public readonly GmailVerification|string $verification,
        /**
         * Newest first, only the days Gmail has numbers for.
         *
         * @var list<GmailDay>
         */
        public readonly array $days,
        /**
         * @var list<GmailRequirement>
         */
        public readonly array $requirements,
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
            verification: Wire::enum(GmailVerification::class, $data['verification'] ?? null),
            days: Wire::list($data['days'] ?? null, static fn (mixed $value) => GmailDay::fromArray(Wire::object($value))),
            requirements: Wire::list($data['requirements'] ?? null, static fn (mixed $value) => GmailRequirement::fromArray(Wire::object($value))),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'verification' => $this->verification,
            'days' => $this->days,
            'requirements' => $this->requirements,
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
