<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->audit`: list(). */
class Audit extends Resource
{
    /**
     * Show what happened in an org.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{
     *     limit?: int,
     *     actor?: string,
     *     kind?: string,
     *     since?: int|string,
     *     until?: int|string,
     *     before?: string,
     * } $params
     *   - `limit`: How many rows to return, 1 to 200. Defaults to 50.
     *   - `actor`: Who did it: a whole address, or part of one.
     *   - `kind`: Only events of this kind, such as `member_invited`.
     *   - `since`: From this moment on: milliseconds, an ISO time, or a day
     *     (YYYY-MM-DD, from its start in UTC).
     *   - `until`: Up to this moment: milliseconds, an ISO time, or a day
     *     (YYYY-MM-DD, to its end in UTC).
     *   - `before`: The id of the last row you have, for the rows before it.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\Audit>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/audit#audit.list
     */
    public function list(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('audit.list', $params, $options), static fn (mixed $value) => Types\Audit::fromArray(Wire::object($value)));
    }
}
