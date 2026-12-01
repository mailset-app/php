<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->avatars`: set(), remove(). */
class Avatars extends Resource
{
    /**
     * Set a mailbox’s picture from a PNG, JPEG or WebP file.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{address: string, name: string, data: string} $params
     *   - `address`: The mailbox’s address.
     *   - `name`: The picture file’s name.
     *   - `data`: The file, base64.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/avatars#avatars.set
     */
    public function set(array $params, array $options = []): Types\AvatarsSetResult
    {
        return Types\AvatarsSetResult::fromArray(Wire::object($this->callCommand('avatars.set', $params, $options)));
    }

    /**
     * Remove a mailbox’s picture.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{address: string} $params
     *   - `address`: The mailbox’s address.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/avatars#avatars.remove
     */
    public function remove(array $params, array $options = []): Types\AvatarsRemoveResult
    {
        return Types\AvatarsRemoveResult::fromArray(Wire::object($this->callCommand('avatars.remove', $params, $options)));
    }
}
