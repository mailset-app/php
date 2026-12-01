<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->imports`: start(), list(), cancel(). */
class Imports extends Resource
{
    /**
     * Copy a mailbox’s mail from a Google account: opens Google to connect.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{mailbox: string, addresses?: list<string>} $params
     *   - `mailbox`: The mailbox the mail is copied into.
     *   - `addresses`: Which of the mailbox’s addresses. Leave out for all
     *     of them.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/imports#imports.start
     */
    public function start(array $params, array $options = []): Types\ImportsStartResult
    {
        return Types\ImportsStartResult::fromArray(Wire::object($this->callCommand('imports.start', $params, $options)));
    }

    /**
     * List Gmail imports.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\Import>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/imports#imports.list
     */
    public function list(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('imports.list', $params, $options), static fn (mixed $value) => Types\Import::fromArray(Wire::object($value)));
    }

    /**
     * Stop an import and end its access to Google.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{id: string} $params
     *   - `id`: The import’s id, from `imports list`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/imports#imports.cancel
     */
    public function cancel(array $params, array $options = []): Types\ImportsCancelResult
    {
        return Types\ImportsCancelResult::fromArray(Wire::object($this->callCommand('imports.cancel', $params, $options)));
    }
}
