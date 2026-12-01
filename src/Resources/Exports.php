<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->exports`: start(), list(), cancel(), link(). */
class Exports extends Resource
{
    /**
     * Start an export of your whole account.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/exports#exports.start
     */
    public function start(array $params = [], array $options = []): Types\Export
    {
        return Types\Export::fromArray(Wire::object($this->callCommand('exports.start', $params, $options)));
    }

    /**
     * Show your data exports.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\Export>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/exports#exports.list
     */
    public function list(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('exports.list', $params, $options), static fn (mixed $value) => Types\Export::fromArray(Wire::object($value)));
    }

    /**
     * Stop an export, or delete a finished one.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{id: string} $params
     *   - `id`: The export’s id, from `exports list`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/exports#exports.cancel
     */
    public function cancel(array $params, array $options = []): Types\ExportsCancelResult
    {
        return Types\ExportsCancelResult::fromArray(Wire::object($this->callCommand('exports.cancel', $params, $options)));
    }

    /**
     * Get a short-lived download link for an export.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. May need a
     * passkey approval.
     *
     * @param array{id: string} $params
     *   - `id`: The export’s id, from `exports list`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/exports#exports.link
     */
    public function link(array $params, array $options = []): Types\ExportLink
    {
        return Types\ExportLink::fromArray(Wire::object($this->callCommand('exports.link', $params, $options)));
    }
}
