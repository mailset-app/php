<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->attachments`: get(). */
class Attachments extends Resource
{
    /**
     * Download an attachment.
     *
     * A MAILSET_KEY with the read grant, or a MAILSET_TOKEN.
     *
     * @param array{id: string} $params
     *   - `id`: The attachment’s id, from the message it came on in `threads
     *     get`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/attachments#attachments.get
     */
    public function get(array $params, array $options = []): Types\AttachmentsGetResult
    {
        return Types\AttachmentsGetResult::fromArray(Wire::object($this->callCommand('attachments.get', $params, $options)));
    }
}
