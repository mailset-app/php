<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->paperkey`: status(), rotate(). */
class Paperkey extends Resource
{
    /**
     * Show whether the org’s paper key needs replacing.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: owner
     * or above.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/paperkey#paperkey.status
     */
    public function status(array $params = [], array $options = []): Types\PaperKeyStatus
    {
        return Types\PaperKeyStatus::fromArray(Wire::object($this->callCommand('paperkey.status', $params, $options)));
    }

    /**
     * Replace the org’s paper key. The CLI makes the new one and shows it
     * once.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: owner
     * or above. May need a passkey approval.
     *
     * @param array{recipient: string} $params
     *   - `recipient`: The new paper key’s public half. The CLI makes the
     *     key and sends only this.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/paperkey#paperkey.rotate
     */
    public function rotate(array $params, array $options = []): Types\PaperKeyStatus
    {
        return Types\PaperKeyStatus::fromArray(Wire::object($this->callCommand('paperkey.rotate', $params, $options)));
    }
}
