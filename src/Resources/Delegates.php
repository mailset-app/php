<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->delegates`: list(), add(), remove(). */
class Delegates extends Resource
{
    /**
     * Show who can use a mailbox you hold.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role:
     * member or above.
     *
     * @param array{mailbox: string} $params
     *   - `mailbox`: The mailbox’s address.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/delegates#delegates.list
     */
    public function list(array $params, array $options = []): Types\Delegates
    {
        return Types\Delegates::fromArray(Wire::object($this->callCommand('delegates.list', $params, $options)));
    }

    /**
     * Let someone in the org read and send from your mailbox.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role:
     * member or above. May need a passkey approval.
     *
     * @param array{mailbox: string, member: string} $params
     *   - `mailbox`: Your mailbox’s address.
     *   - `member`: The member’s address.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/delegates#delegates.add
     */
    public function add(array $params, array $options = []): Types\Delegates
    {
        return Types\Delegates::fromArray(Wire::object($this->callCommand('delegates.add', $params, $options)));
    }

    /**
     * Stop someone using your mailbox.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role:
     * member or above.
     *
     * @param array{mailbox: string, member: string} $params
     *   - `mailbox`: Your mailbox’s address.
     *   - `member`: The member’s address.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/delegates#delegates.remove
     */
    public function remove(array $params, array $options = []): Types\DelegatesRemoveResult
    {
        return Types\DelegatesRemoveResult::fromArray(Wire::object($this->callCommand('delegates.remove', $params, $options)));
    }
}
