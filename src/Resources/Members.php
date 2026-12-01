<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/**
 * `$mailset->members`: list(), invite(), role(), plan(), remove(),
 * deactivate(), reactivate(), restore(), delete().
 */
class Members extends Resource
{
    /**
     * List the people in an org.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role:
     * member or above.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\Member>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/members#members.list
     */
    public function list(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('members.list', $params, $options), static fn (mixed $value) => Types\Member::fromArray(Wire::object($value)));
    }

    /**
     * Invite someone to an org and email them the link.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{
     *     email: string,
     *     name?: string,
     *     role?: 'owner'|'admin'|'member',
     *     note?: string,
     *     noEmail?: bool,
     *     yes?: bool,
     * } $params
     *   - `email`: The address to invite.
     *   - `name`: Their name: the email is addressed and greeted by it, and
     *     their account starts with it.
     *   - `role`: Their role in the org: `owner`, `admin` or `member`.
     *     Defaults to "member".
     *   - `note`: One line of your own words for the invite email, up to 500
     *     characters.
     *   - `noEmail`: Only make the link: nothing is emailed. Defaults to
     *     false.
     *   - `yes`: Past the plan’s members this adds a paid seat: yes, go
     *     ahead. Defaults to false.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/members#members.invite
     */
    public function invite(array $params, array $options = []): Types\MembersInviteResult
    {
        return Types\MembersInviteResult::fromArray(Wire::object($this->callCommand('members.invite', $params, $options)));
    }

    /**
     * Change someone’s role in an org.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{email: string, role: 'owner'|'admin'|'member'} $params
     *   - `email`: The member’s address.
     *   - `role`: Their new role: `owner`, `admin` or `member`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/members#members.role
     */
    public function role(array $params, array $options = []): Types\MembersRoleResult
    {
        return Types\MembersRoleResult::fromArray(Wire::object($this->callCommand('members.role', $params, $options)));
    }

    /**
     * Show what deactivating or removing someone would do.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{email: string} $params
     *   - `email`: The member’s address.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/members#members.plan
     */
    public function plan(array $params, array $options = []): Types\MemberPlan
    {
        return Types\MemberPlan::fromArray(Wire::object($this->callCommand('members.plan', $params, $options)));
    }

    /**
     * Remove someone from an org for good. To keep their mail, use deactivate.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{email: string, reassignTo?: string} $params
     *   - `email`: The member’s address.
     *   - `reassignTo`: Who takes the mailboxes only they had. Leave out to
     *     keep them with nobody.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/members#members.remove
     */
    public function remove(array $params, array $options = []): Types\MemberRemoved
    {
        return Types\MemberRemoved::fromArray(Wire::object($this->callCommand('members.remove', $params, $options)));
    }

    /**
     * Stop someone signing in: their mail and mailboxes stay.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{email: string, refuseMail?: bool} $params
     *   - `email`: The member’s address.
     *   - `refuseMail`: Refuse new mail to the mailboxes nobody else can
     *     open. Off: it keeps arriving. Defaults to false.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/members#members.deactivate
     */
    public function deactivate(array $params, array $options = []): Types\MemberDeactivated
    {
        return Types\MemberDeactivated::fromArray(Wire::object($this->callCommand('members.deactivate', $params, $options)));
    }

    /**
     * Bring someone deactivated back, with the same access.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{email: string} $params
     *   - `email`: The member’s address.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/members#members.reactivate
     */
    public function reactivate(array $params, array $options = []): Types\MembersReactivateResult
    {
        return Types\MembersReactivateResult::fromArray(Wire::object($this->callCommand('members.reactivate', $params, $options)));
    }

    /**
     * Make a one-time link for a member who lost every passkey.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: owner
     * or above. May need a passkey approval.
     *
     * @param array{email: string} $params
     *   - `email`: The member’s address.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/members#members.restore
     */
    public function restore(array $params, array $options = []): Types\RestoreLink
    {
        return Types\RestoreLink::fromArray(Wire::object($this->callCommand('members.restore', $params, $options)));
    }

    /**
     * Delete someone’s account: deactivate them unless you mean this.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{email: string, handTo?: string} $params
     *   - `email`: The member’s address.
     *   - `handTo`: The owner who takes mailboxes only they could open.
     *     Leave out for you, or the org’s oldest owner.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/members#members.delete
     */
    public function delete(array $params, array $options = []): Types\MemberDeletion
    {
        return Types\MemberDeletion::fromArray(Wire::object($this->callCommand('members.delete', $params, $options)));
    }
}
