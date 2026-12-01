<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Me, as Mailset answers it. */
final class Me implements \JsonSerializable
{
    public function __construct(
        /** The account signed in. */
        public readonly MeUser $user,
        /**
         * The orgs the account is in.
         *
         * @var list<OrgRef>
         */
        public readonly array $orgs,
        /** The device, token or app key this call is signed in as. */
        public readonly MeDevice $device,
        /**
         * The address new mail goes out from. Null when they haven’t picked
         * one.
         */
        public readonly ?string $defaultFrom,
        /**
         * When this session ends, in ms since the epoch, unless it’s ended
         * sooner. Only `whoami` says it.
         */
        public readonly ?int $sessionEndsAt = null,
        /**
         * The user handle the account’s passkeys carry. Only `whoami` says it,
         * and only to a person’s own device.
         */
        public readonly ?string $passkeyHandle = null,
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
            user: MeUser::fromArray(Wire::object($data['user'] ?? null)),
            orgs: Wire::list($data['orgs'] ?? null, static fn (mixed $value) => OrgRef::fromArray(Wire::object($value))),
            device: MeDevice::fromArray(Wire::object($data['device'] ?? null)),
            defaultFrom: isset($data['defaultFrom']) ? Wire::string($data['defaultFrom']) : null,
            sessionEndsAt: isset($data['sessionEndsAt']) ? Wire::int($data['sessionEndsAt']) : null,
            passkeyHandle: isset($data['passkeyHandle']) ? Wire::string($data['passkeyHandle']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'user' => $this->user,
            'orgs' => $this->orgs,
            'device' => $this->device,
            'defaultFrom' => $this->defaultFrom,
        ];
        if ($this->sessionEndsAt !== null) {
            $out['sessionEndsAt'] = $this->sessionEndsAt;
        }
        if ($this->passkeyHandle !== null) {
            $out['passkeyHandle'] = $this->passkeyHandle;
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
