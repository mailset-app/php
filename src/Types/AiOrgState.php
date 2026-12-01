<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** AiOrgState, as Mailset answers it. */
final class AiOrgState implements \JsonSerializable
{
    public function __construct(
        /** The org’s id. */
        public readonly string $id,
        /** The org’s name. */
        public readonly string $name,
        public readonly Role|string $role,
        /**
         * What the org chose to run AI on. `mailset`: Mailset’s key. `own`:
         * the org’s own key. `off`: no AI.
         */
        public readonly AiSource|string $source,
        /** What calls go to right now; null when nothing does. */
        public readonly AiOrgStateUsing|string|null $using,
        /** Mailset’s key is open to this org. */
        public readonly bool $mailsetAllowed,
        /** What to tell people about the org’s AI right now, if anything. */
        public readonly AiStatusBanner|string|null $banner,
        /** The org’s own key. Owners and admins only. */
        public readonly ?AiKey $key,
        /** The month’s AI credit. Owners and admins only. */
        public readonly ?AiCredit $credit,
        /**
         * This month on the org’s own key, at the provider’s list prices.
         * Owners and admins only.
         */
        public readonly ?AiOrgStateOwn $own,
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
            role: Wire::enum(Role::class, $data['role'] ?? null),
            source: Wire::enum(AiSource::class, $data['source'] ?? null),
            using: isset($data['using']) ? Wire::enum(AiOrgStateUsing::class, $data['using']) : null,
            mailsetAllowed: Wire::bool($data['mailsetAllowed'] ?? null),
            banner: isset($data['banner']) ? Wire::enum(AiStatusBanner::class, $data['banner']) : null,
            key: isset($data['key']) ? AiKey::fromArray(Wire::object($data['key'])) : null,
            credit: isset($data['credit']) ? AiCredit::fromArray(Wire::object($data['credit'])) : null,
            own: isset($data['own']) ? AiOrgStateOwn::fromArray(Wire::object($data['own'])) : null,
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
            'role' => $this->role,
            'source' => $this->source,
            'using' => $this->using,
            'mailsetAllowed' => $this->mailsetAllowed,
            'banner' => $this->banner,
            'key' => $this->key,
            'credit' => $this->credit,
            'own' => $this->own,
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
