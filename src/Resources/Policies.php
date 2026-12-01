<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->policies`: get(), set(). */
class Policies extends Resource
{
    /**
     * Show the org’s policies.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role:
     * member or above.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/policies#policies.get
     */
    public function get(array $params = [], array $options = []): Types\Policies
    {
        return Types\Policies::fromArray(Wire::object($this->callCommand('policies.get', $params, $options)));
    }

    /**
     * Change the org’s policies.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{
     *     forwarding?: 'passkey'|'never',
     *     sharedAi?: bool,
     *     sessionDays?: int,
     * } $params
     *   - `forwarding`: Forwarding rules: allowed with a `passkey` check, or
     *     `never`.
     *   - `sharedAi`: Whether AI runs on shared mailboxes.
     *   - `sessionDays`: How long a new sign-in lasts, in days: 30, 7 or 0.5
     *     (12 hours).
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/policies#policies.set
     */
    public function set(array $params = [], array $options = []): Types\Policies
    {
        return Types\Policies::fromArray(Wire::object($this->callCommand('policies.set', $params, $options)));
    }
}
