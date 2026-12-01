<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->vacation`: list(), set(). */
class Vacation extends Resource
{
    /**
     * Show the vacation reply on each of your mailboxes.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\Vacation>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/vacation#vacation.list
     */
    public function list(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('vacation.list', $params, $options), static fn (mixed $value) => Types\Vacation::fromArray(Wire::object($value)));
    }

    /**
     * Set a mailbox’s vacation reply.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{
     *     mailbox: string,
     *     on?: bool,
     *     subject?: string,
     *     text?: string,
     *     startsAt?: int|string|null,
     *     endsAt?: int|string|null,
     * } $params
     *   - `mailbox`: The mailbox’s address.
     *   - `on`: Turn the reply on or off.
     *   - `subject`: The reply’s subject.
     *   - `text`: The reply’s text.
     *   - `startsAt`: When it starts replying: ms since the epoch, or an ISO
     *     date and time with its offset (`2026-12-07T09:00:00Z`). Null clears
     *     it.
     *   - `endsAt`: When it stops: ms since the epoch, or an ISO date and
     *     time with its offset (`2026-12-07T09:00:00Z`). Null clears it.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/vacation#vacation.set
     */
    public function set(array $params, array $options = []): Types\Vacation
    {
        return Types\Vacation::fromArray(Wire::object($this->callCommand('vacation.set', $params, $options)));
    }
}
