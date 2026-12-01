<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->postmaster`: status(), connect(), disconnect(). */
class Postmaster extends Resource
{
    /**
     * The Google account connected to Postmaster Tools, and Gmail’s view of
     * each domain.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/postmaster#postmaster.status
     */
    public function status(array $params = [], array $options = []): Types\PostmasterStatus
    {
        return Types\PostmasterStatus::fromArray(Wire::object($this->callCommand('postmaster.status', $params, $options)));
    }

    /**
     * Connect a Google account so Mailset can read Gmail’s numbers: opens
     * Google.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/postmaster#postmaster.connect
     */
    public function connect(array $params = [], array $options = []): Types\PostmasterConnectResult
    {
        return Types\PostmasterConnectResult::fromArray(Wire::object($this->callCommand('postmaster.connect', $params, $options)));
    }

    /**
     * End Mailset’s access to Postmaster Tools at Google.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/postmaster#postmaster.disconnect
     */
    public function disconnect(array $params = [], array $options = []): Types\PostmasterDisconnectResult
    {
        return Types\PostmasterDisconnectResult::fromArray(Wire::object($this->callCommand('postmaster.disconnect', $params, $options)));
    }
}
