<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/**
 * `$mailset->groups`: list(), add(), update(), remove(), addMember(),
 * removeMember().
 */
class Groups extends Resource
{
    /**
     * List an org’s groups.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\Group>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/groups#groups.list
     */
    public function list(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('groups.list', $params, $options), static fn (mixed $value) => Types\Group::fromArray(Wire::object($value)));
    }

    /**
     * Add a group: one address, a copy to every member mailbox.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{
     *     address: string,
     *     name?: string,
     *     senders?: 'anyone'|'org'|'members',
     *     members?: list<string>,
     * } $params
     *   - `address`: The group’s address, on one of the org’s domains.
     *   - `name`: A name for the group. Defaults to "".
     *   - `senders`: Who may write to it: `anyone`, people in the `org`, or
     *     only its `members`. Defaults to "org".
     *   - `members`: Mailboxes and other groups, by address. Defaults to [].
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/groups#groups.add
     */
    public function add(array $params, array $options = []): Types\Group
    {
        return Types\Group::fromArray(Wire::object($this->callCommand('groups.add', $params, $options)));
    }

    /**
     * Rename a group, or change who can send to it.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{
     *     address: string,
     *     name?: string,
     *     senders?: 'anyone'|'org'|'members',
     * } $params
     *   - `address`: The group’s address.
     *   - `name`: A new name for the group.
     *   - `senders`: Who may write to it: `anyone`, people in the `org`, or
     *     only its `members`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/groups#groups.update
     */
    public function update(array $params, array $options = []): Types\Group
    {
        return Types\Group::fromArray(Wire::object($this->callCommand('groups.update', $params, $options)));
    }

    /**
     * Delete a group. Its members keep their mail.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{address: string} $params
     *   - `address`: The group’s address.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/groups#groups.remove
     */
    public function remove(array $params, array $options = []): Types\GroupsRemoveResult
    {
        return Types\GroupsRemoveResult::fromArray(Wire::object($this->callCommand('groups.remove', $params, $options)));
    }

    /**
     * Add a mailbox or group to a group.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{address: string, member: string} $params
     *   - `address`: The group’s address.
     *   - `member`: The mailbox or group to add or take out, by address.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/groups#groups.addMember
     */
    public function addMember(array $params, array $options = []): Types\Group
    {
        return Types\Group::fromArray(Wire::object($this->callCommand('groups.addMember', $params, $options)));
    }

    /**
     * Take a mailbox or group out of a group.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{address: string, member: string} $params
     *   - `address`: The group’s address.
     *   - `member`: The mailbox or group to add or take out, by address.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/groups#groups.removeMember
     */
    public function removeMember(array $params, array $options = []): Types\Group
    {
        return Types\Group::fromArray(Wire::object($this->callCommand('groups.removeMember', $params, $options)));
    }
}
