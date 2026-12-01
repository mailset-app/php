<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/**
 * `$mailset->senders`: connect(), disconnect(), accounts(), create(), photo(),
 * list(), keep(), get(), unsubscribe(), trash().
 */
class Senders extends Resource
{
    /**
     * Connect your Google Workspace or Cloud Identity org, so Mailset can make
     * the Google users behind sender photos: opens Google.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/senders#senders.connect
     */
    public function connect(array $params = [], array $options = []): Types\SendersConnectResult
    {
        return Types\SendersConnectResult::fromArray(Wire::object($this->callCommand('senders.connect', $params, $options)));
    }

    /**
     * End Mailset’s access to your Google org at Google.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/senders#senders.disconnect
     */
    public function disconnect(array $params = [], array $options = []): Types\SendersDisconnectResult
    {
        return Types\SendersDisconnectResult::fromArray(Wire::object($this->callCommand('senders.disconnect', $params, $options)));
    }

    /**
     * The addresses you send from, and whether each has a Google user with a
     * photo, the picture Gmail shows beside your mail. A domain narrows it.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{domain?: string} $params
     *   - `domain`: Only addresses at this domain.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/senders#senders.accounts
     */
    public function accounts(array $params = [], array $options = []): Types\SenderAccounts
    {
        return Types\SenderAccounts::fromArray(Wire::object($this->callCommand('senders.accounts', $params, $options)));
    }

    /**
     * Make the Google user for a sending address, so Gmail shows its photo.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{
     *     address: string,
     *     name: string,
     *     photo?: string,
     *     photoName?: string,
     * } $params
     *   - `address`: The sending address the Google user is for.
     *   - `name`: The user’s name, as “First Last”.
     *   - `photo`: The photo, base64.
     *   - `photoName`: The photo file’s name.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/senders#senders.create
     */
    public function create(array $params, array $options = []): Types\SenderCreated
    {
        return Types\SenderCreated::fromArray(Wire::object($this->callCommand('senders.create', $params, $options)));
    }

    /**
     * Replace the photo of a sending address’s Google user.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{address: string, file: string, fileName?: string} $params
     *   - `address`: The sending address whose Google user gets the photo.
     *   - `file`: The photo, base64.
     *   - `fileName`: The photo file’s name.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/senders#senders.photo
     */
    public function photo(array $params, array $options = []): Types\SenderPhotoSet
    {
        return Types\SenderPhotoSet::fromArray(Wire::object($this->callCommand('senders.photo', $params, $options)));
    }

    /**
     * List who writes to your mailboxes, and how much of it you open.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{mailbox?: string, query?: string} $params
     *   - `mailbox`: Only this mailbox’s senders.
     *   - `query`: Only senders whose name or address has this in it.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\Sender>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/senders#senders.list
     */
    public function list(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('senders.list', $params, $options), static fn (mixed $value) => Types\Sender::fromArray(Wire::object($value)));
    }

    /**
     * Say yes to a new sender, so they stop showing as new.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{mailbox: string, address: string} $params
     *   - `mailbox`: One of your mailboxes, by address.
     *   - `address`: The sender’s address.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/senders#senders.keep
     */
    public function keep(array $params, array $options = []): Types\SendersKeepResult
    {
        return Types\SendersKeepResult::fromArray(Wire::object($this->callCommand('senders.keep', $params, $options)));
    }

    /**
     * Show how one sender’s mail arrived and what they wrote lately.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{mailbox: string, address: string} $params
     *   - `mailbox`: One of your mailboxes, by address.
     *   - `address`: The sender’s address.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/senders#senders.get
     */
    public function get(array $params, array $options = []): Types\SenderDetail
    {
        return Types\SenderDetail::fromArray(Wire::object($this->callCommand('senders.get', $params, $options)));
    }

    /**
     * Ask a sender to stop writing to one mailbox, by the newest mail they
     * sent it.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{mailbox: string, address: string} $params
     *   - `mailbox`: One of your mailboxes, by address.
     *   - `address`: The sender’s address.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/senders#senders.unsubscribe
     */
    public function unsubscribe(array $params, array $options = []): Types\UnsubscribeResult
    {
        return Types\UnsubscribeResult::fromArray(Wire::object($this->callCommand('senders.unsubscribe', $params, $options)));
    }

    /**
     * Move what a sender sent to one mailbox into Trash.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{mailbox: string, address: string} $params
     *   - `mailbox`: One of your mailboxes, by address.
     *   - `address`: The sender’s address.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/senders#senders.trash
     */
    public function trash(array $params, array $options = []): Types\SendersTrashResult
    {
        return Types\SendersTrashResult::fromArray(Wire::object($this->callCommand('senders.trash', $params, $options)));
    }
}
