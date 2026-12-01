<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->codes`: latest(). */
class Codes extends Resource
{
    /**
     * The newest one-time code mailed to an address you can read.
     *
     * A MAILSET_KEY with the read grant, or a MAILSET_TOKEN.
     *
     * @param array{to: string, from?: string, within?: int|string} $params
     *   - `to`: The address the code was mailed to: a mailbox you can read,
     *     or an alias, +tag, catch-all or group that delivers into one.
     *   - `from`: Only mail from this sender: an address, or a domain with
     *     its subdomains (`yahoo.com`).
     *   - `within`: How far back to look: `30m`, `2h`, `1d`, or minutes as a
     *     number. 30 minutes unless given, a day at most.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/codes#codes.latest
     */
    public function latest(array $params, array $options = []): Types\CodeFound
    {
        return Types\CodeFound::fromArray(Wire::object($this->callCommand('codes.latest', $params, $options)));
    }
}
