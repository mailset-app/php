<?php

declare(strict_types=1);

namespace Mailset;

/**
 * An address Mailset left out of a message, and why. `private_relay`:
 * Apple's Hide My Email (`@privaterelay.appleid.com`), which refuses mail
 * from senders your app never registered with Apple. `disposable`: a
 * temporary inbox, like mailinator.com, that nobody reads. `unsubscribed`:
 * they used Mailset's unsubscribe link in this mailbox's promotional mail.
 * A reason this version doesn't know yet still shows, as Mailset names it.
 */
final class Skipped implements \JsonSerializable
{
    public function __construct(
        public readonly string $address,
        /** @var 'private_relay'|'disposable'|'unsubscribed'|string */
        public readonly string $reason,
    ) {
    }

    /** @return array{address: string, reason: string} */
    public function jsonSerialize(): array
    {
        return ['address' => $this->address, 'reason' => $this->reason];
    }
}
