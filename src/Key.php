<?php

declare(strict_types=1);

namespace Mailset;

use Mailset\Internal\Transport;
use Mailset\Internal\Wire;

/** This client's `MAILSET_KEY`: `$mailset->key`. */
final class Key
{
    /** @internal Made by the client. */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * Proves the key still works and keeps it alive: a key unused for 90 days
     * stops. Call it when your server starts and once a day, so a product
     * that sends rarely never loses its key, and a revoked one shows up in
     * your logs before a customer misses an email.
     *
     * It answers the key's status (`grants.current`): its name, when it
     * expires, whether its mail is paused, each mailbox it reaches (what it
     * may do there, the addresses it sends as, whether their domain can send)
     * and, for a domain key, its sending-only domain under `domains`, with
     * whether it can send. A mailbox key has no domains; a domain key has no
     * mailboxes.
     *
     * @throws MailsetException When the key is refused, or Mailset can't be reached.
     */
    public function check(): Types\KeyStatus
    {
        return Types\KeyStatus::fromArray(Wire::object($this->transport->call('grants.current', [])));
    }
}
