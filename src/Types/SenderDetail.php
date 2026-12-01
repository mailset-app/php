<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** SenderDetail, as Mailset answers it. */
final class SenderDetail implements \JsonSerializable
{
    public function __construct(
        /** The mailbox they write to. */
        public readonly string $mailbox,
        /** Their address. */
        public readonly string $address,
        /**
         * How their newest message arrived. Null when nothing of theirs is
         * kept, or it was imported.
         */
        public readonly ?MessageAuth $auth,
        /** You have written in one of their conversations. */
        public readonly bool $answered,
        /**
         * Their newest conversations, newest first.
         *
         * @var list<Conversation>
         */
        public readonly array $threads,
        /**
         * Their newest message was imported: whether Google, where it arrived,
         * said it is really from their domain.
         */
        public readonly ?bool $imported = null,
        /**
         * Their newest message was filed here by Mailset itself. Present only
         * when true. Always true.
         */
        public readonly ?bool $byMailset = null,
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
            mailbox: Wire::string($data['mailbox'] ?? null),
            address: Wire::string($data['address'] ?? null),
            auth: isset($data['auth']) ? MessageAuth::fromArray(Wire::object($data['auth'])) : null,
            answered: Wire::bool($data['answered'] ?? null),
            threads: Wire::list($data['threads'] ?? null, static fn (mixed $value) => Conversation::fromArray(Wire::object($value))),
            imported: isset($data['imported']) ? Wire::bool($data['imported']) : null,
            byMailset: isset($data['byMailset']) ? Wire::bool($data['byMailset']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'mailbox' => $this->mailbox,
            'address' => $this->address,
            'auth' => $this->auth,
            'answered' => $this->answered,
            'threads' => $this->threads,
        ];
        if ($this->imported !== null) {
            $out['imported'] = $this->imported;
        }
        if ($this->byMailset !== null) {
            $out['byMailset'] = $this->byMailset;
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
