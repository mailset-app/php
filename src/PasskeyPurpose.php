<?php

declare(strict_types=1);

namespace Mailset;

/** What a passkey has to approve, as a `step_up_required` refusal names it. */
final class PasskeyPurpose implements \JsonSerializable
{
    public function __construct(
        /** What it's about: a `domain`, a `mailbox`, a `member` and so on. */
        public readonly string $kind,
        /** The action itself. */
        public readonly string $id,
        /** The org it's in, or null for a person's own account. */
        public readonly ?string $org = null,
    ) {
    }

    /** @return array{kind: string, id: string, org: string|null} */
    public function jsonSerialize(): array
    {
        return ['kind' => $this->kind, 'id' => $this->id, 'org' => $this->org];
    }
}
