<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->sending->suppressions`: list(), remove(). */
class SendingSuppressions extends Resource
{
    /**
     * The addresses a sending domain won’t write to.
     *
     * A MAILSET_KEY with the campaigns grant, or a MAILSET_TOKEN. Role: admin
     * or above.
     *
     * @param array{domain: string, cursor?: string} $params
     *   - `domain`: The sending domain, such as `news.example.com`.
     *   - `cursor`: The `next` of the page before, for the page after it.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/sending#sending.suppressions.list
     */
    public function list(array $params, array $options = []): Types\SuppressionPage
    {
        return Types\SuppressionPage::fromArray(Wire::object($this->callCommand('sending.suppressions.list', $params, $options)));
    }

    /**
     * Let a sending domain write to an address again.
     *
     * A MAILSET_KEY with the campaigns grant, or a MAILSET_TOKEN. Role: admin
     * or above.
     *
     * @param array{domain: string, address: string} $params
     *   - `domain`: The sending domain, such as `news.example.com`.
     *   - `address`: The address the domain may write to again.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/sending#sending.suppressions.remove
     */
    public function remove(array $params, array $options = []): Types\SendingSuppressionsRemoveResult
    {
        return Types\SendingSuppressionsRemoveResult::fromArray(Wire::object($this->callCommand('sending.suppressions.remove', $params, $options)));
    }
}
