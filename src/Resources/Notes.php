<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->notes`: add(). */
class Notes extends Resource
{
    /**
     * Leave a note in a shared conversation, for the team only.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{threadId: string, text: string} $params
     *   - `threadId`: The conversation’s id.
     *   - `text`: The note, up to 10,000 characters.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/notes#notes.add
     */
    public function add(array $params, array $options = []): Types\Note
    {
        return Types\Note::fromArray(Wire::object($this->callCommand('notes.add', $params, $options)));
    }
}
