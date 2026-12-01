<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->activity`: list(). */
class Activity extends Resource
{
    /**
     * Show what your account has done: sign-ins, devices, passkeys.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{limit?: int, before?: string} $params
     *   - `limit`: How many rows to return, 1 to 200. Defaults to 50.
     *   - `before`: The id of the last row you have, for the rows before it.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\Audit>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/activity#activity.list
     */
    public function list(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('activity.list', $params, $options), static fn (mixed $value) => Types\Audit::fromArray(Wire::object($value)));
    }
}
