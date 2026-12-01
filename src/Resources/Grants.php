<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->grants`: current(). */
class Grants extends Resource
{
    /**
     * Show what this app key may do: its mailbox or sending domain, and
     * whether it can send.
     *
     * Only a MAILSET_KEY (an app key).
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/grants#grants.current
     */
    public function current(array $params = [], array $options = []): Types\KeyStatus
    {
        return Types\KeyStatus::fromArray(Wire::object($this->callCommand('grants.current', $params, $options)));
    }
}
