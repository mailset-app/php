<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->contacts->photo`: set(), remove(). */
class ContactsPhoto extends Resource
{
    /**
     * Set a contact’s photo from a PNG, JPEG or WebP file.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{id: string, name: string, data: string} $params
     *   - `id`: The contact’s id.
     *   - `name`: The photo file’s name.
     *   - `data`: The file, base64.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/contacts#contacts.photo.set
     */
    public function set(array $params, array $options = []): Types\ContactsPhotoSetResult
    {
        return Types\ContactsPhotoSetResult::fromArray(Wire::object($this->callCommand('contacts.photo.set', $params, $options)));
    }

    /**
     * Remove a contact’s photo.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{id: string} $params
     *   - `id`: The contact’s id.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/contacts#contacts.photo.remove
     */
    public function remove(array $params, array $options = []): Types\ContactsPhotoRemoveResult
    {
        return Types\ContactsPhotoRemoveResult::fromArray(Wire::object($this->callCommand('contacts.photo.remove', $params, $options)));
    }
}
