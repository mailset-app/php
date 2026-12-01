<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Contact, as Mailset answers it. */
final class Contact implements \JsonSerializable
{
    public function __construct(
        /** The contact’s id. */
        public readonly string $id,
        /** The full name as shown. */
        public readonly string $name,
        public readonly string $firstName,
        public readonly string $middleName,
        public readonly string $lastName,
        public readonly string $prefix,
        public readonly string $suffix,
        public readonly string $nickname,
        public readonly string $company,
        public readonly string $title,
        public readonly string $department,
        /**
         * @var list<ContactEmail>
         */
        public readonly array $emails,
        /**
         * @var list<ContactPhone>
         */
        public readonly array $phones,
        /**
         * @var list<ContactAddress>
         */
        public readonly array $addresses,
        /**
         * @var list<ContactWebsite>
         */
        public readonly array $websites,
        public readonly string $birthday,
        public readonly string $notes,
        /**
         * The labels on the contact, by name.
         *
         * @var list<string>
         */
        public readonly array $labels,
        /**
         * @var list<ContactOtherItem>
         */
        public readonly array $other,
        /** A short-lived URL for their photo. Null: none, so show initials. */
        public readonly ?string $picture,
        /** When it was saved, in ms since the epoch. */
        public readonly int $createdAt,
        /** When it last changed, in ms since the epoch. */
        public readonly int $updatedAt,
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
            firstName: Wire::string($data['firstName'] ?? null),
            middleName: Wire::string($data['middleName'] ?? null),
            lastName: Wire::string($data['lastName'] ?? null),
            prefix: Wire::string($data['prefix'] ?? null),
            suffix: Wire::string($data['suffix'] ?? null),
            nickname: Wire::string($data['nickname'] ?? null),
            company: Wire::string($data['company'] ?? null),
            title: Wire::string($data['title'] ?? null),
            department: Wire::string($data['department'] ?? null),
            emails: Wire::list($data['emails'] ?? null, static fn (mixed $value) => ContactEmail::fromArray(Wire::object($value))),
            phones: Wire::list($data['phones'] ?? null, static fn (mixed $value) => ContactPhone::fromArray(Wire::object($value))),
            addresses: Wire::list($data['addresses'] ?? null, static fn (mixed $value) => ContactAddress::fromArray(Wire::object($value))),
            websites: Wire::list($data['websites'] ?? null, static fn (mixed $value) => ContactWebsite::fromArray(Wire::object($value))),
            birthday: Wire::string($data['birthday'] ?? null),
            notes: Wire::string($data['notes'] ?? null),
            labels: Wire::list($data['labels'] ?? null, Wire::string(...)),
            other: Wire::list($data['other'] ?? null, static fn (mixed $value) => ContactOtherItem::fromArray(Wire::object($value))),
            picture: isset($data['picture']) ? Wire::string($data['picture']) : null,
            createdAt: Wire::int($data['createdAt'] ?? null),
            updatedAt: Wire::int($data['updatedAt'] ?? null),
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
            'firstName' => $this->firstName,
            'middleName' => $this->middleName,
            'lastName' => $this->lastName,
            'prefix' => $this->prefix,
            'suffix' => $this->suffix,
            'nickname' => $this->nickname,
            'company' => $this->company,
            'title' => $this->title,
            'department' => $this->department,
            'emails' => $this->emails,
            'phones' => $this->phones,
            'addresses' => $this->addresses,
            'websites' => $this->websites,
            'birthday' => $this->birthday,
            'notes' => $this->notes,
            'labels' => $this->labels,
            'other' => $this->other,
            'picture' => $this->picture,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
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
