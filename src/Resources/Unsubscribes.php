<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->unsubscribes`: list(), remove(). */
class Unsubscribes extends Resource
{
    /**
     * Who unsubscribed from a mailbox’s (or a domain key’s domain’s)
     * promotional mail, newest first.
     *
     * A MAILSET_KEY with the send grant, or a MAILSET_TOKEN. Role: admin or
     * above.
     *
     * @param array{mailbox: string, cursor?: string} $params
     *   - `mailbox`: The mailbox whose promotional mail they unsubscribed
     *     from, by its address. For a domain key’s mail, its sending domain,
     *     such as `example.com`.
     *   - `cursor`: The `next` of the page before, for the page after it.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/unsubscribes#unsubscribes.list
     */
    public function list(array $params, array $options = []): Types\UnsubscribePage
    {
        return Types\UnsubscribePage::fromArray(Wire::object($this->callCommand('unsubscribes.list', $params, $options)));
    }

    /**
     * Let a mailbox’s (or a domain key’s domain’s) promotional mail reach an
     * address again, once they ask for it.
     *
     * A MAILSET_KEY with the send grant, or a MAILSET_TOKEN. Role: admin or
     * above.
     *
     * @param array{mailbox: string, address: string} $params
     *   - `mailbox`: The mailbox they unsubscribed from, by its address. For
     *     a domain key’s mail, its sending domain, such as `example.com`.
     *   - `address`: The address that asked for its promotional mail again.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/unsubscribes#unsubscribes.remove
     */
    public function remove(array $params, array $options = []): Types\UnsubscribesRemoveResult
    {
        return Types\UnsubscribesRemoveResult::fromArray(Wire::object($this->callCommand('unsubscribes.remove', $params, $options)));
    }
}
