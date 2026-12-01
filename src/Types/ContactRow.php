<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** ContactRow, as Mailset answers it. */
final class ContactRow implements \JsonSerializable
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        /**
         * @var list<string>
         */
        public readonly array $emails,
        /**
         * @var list<string>
         */
        public readonly array $phones,
        public readonly string $company,
        public readonly string $title,
        /**
         * @var list<string>
         */
        public readonly array $labels,
        public readonly ?string $picture,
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
            name: Wire::string($data['name'] ?? null),
            emails: Wire::list($data['emails'] ?? null, Wire::string(...)),
            phones: Wire::list($data['phones'] ?? null, Wire::string(...)),
            company: Wire::string($data['company'] ?? null),
            title: Wire::string($data['title'] ?? null),
            labels: Wire::list($data['labels'] ?? null, Wire::string(...)),
            picture: isset($data['picture']) ? Wire::string($data['picture']) : null,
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
            'name' => $this->name,
            'emails' => $this->emails,
            'phones' => $this->phones,
            'company' => $this->company,
            'title' => $this->title,
            'labels' => $this->labels,
            'picture' => $this->picture,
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
