<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->forwarding`: list(), set(), remove(), resend(). */
class Forwarding extends Resource
{
    /**
     * Show where each of your mailboxes forwards.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\Forward>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/forwarding#forwarding.list
     */
    public function list(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('forwarding.list', $params, $options), static fn (mixed $value) => Types\Forward::fromArray(Wire::object($value)));
    }

    /**
     * Forward a mailbox’s new mail to an outside address, once that address
     * confirms (one of your inbound routes needs no confirming).
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{mailbox: string, to: string, sent?: bool} $params
     *   - `mailbox`: The mailbox’s address.
     *   - `to`: Where its new mail goes: an outside address, or one of your
     *     inbound routes.
     *   - `sent`: Also what the mailbox sends. Only for one of your inbound
     *     routes. Left out: as it is.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/forwarding#forwarding.set
     */
    public function set(array $params, array $options = []): Types\Forward
    {
        return Types\Forward::fromArray(Wire::object($this->callCommand('forwarding.set', $params, $options)));
    }

    /**
     * Stop forwarding a mailbox.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{mailbox: string} $params
     *   - `mailbox`: The mailbox’s address.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/forwarding#forwarding.remove
     */
    public function remove(array $params, array $options = []): Types\ForwardingRemoveResult
    {
        return Types\ForwardingRemoveResult::fromArray(Wire::object($this->callCommand('forwarding.remove', $params, $options)));
    }

    /**
     * Send the confirmation link to the destination again.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{mailbox: string} $params
     *   - `mailbox`: The mailbox’s address.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/forwarding#forwarding.resend
     */
    public function resend(array $params, array $options = []): Types\Forward
    {
        return Types\Forward::fromArray(Wire::object($this->callCommand('forwarding.resend', $params, $options)));
    }
}
