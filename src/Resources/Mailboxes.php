<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/**
 * `$mailset->mailboxes`: list(), add(), grant(), revoke(), all(),
 * deletePlan(), delete(), receiving(), resume(), reassign(), name().
 */
class Mailboxes extends Resource
{
    /**
     * List the mailboxes you can open.
     *
     * A MAILSET_KEY with the read grant, or a MAILSET_TOKEN.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\Mailbox>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/mailboxes#mailboxes.list
     */
    public function list(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('mailboxes.list', $params, $options), static fn (mixed $value) => Types\Mailbox::fromArray(Wire::object($value)));
    }

    /**
     * Add a mailbox on one of your domains.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{
     *     address: string,
     *     kind?: 'person'|'shared',
     *     members?: list<string>,
     * } $params
     *   - `address`: The new mailbox’s address, on one of the org’s domains.
     *   - `kind`: `person` for one person’s mail, `shared` for a team’s.
     *     Defaults to "person".
     *   - `members`: Who can open it. Empty means you. Defaults to [].
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/mailboxes#mailboxes.add
     */
    public function add(array $params, array $options = []): Types\MailboxesAddResult
    {
        return Types\MailboxesAddResult::fromArray(Wire::object($this->callCommand('mailboxes.add', $params, $options)));
    }

    /**
     * Give someone in the org access to a mailbox.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{address: string, member: string} $params
     *   - `address`: The mailbox’s address.
     *   - `member`: The member’s address.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/mailboxes#mailboxes.grant
     */
    public function grant(array $params, array $options = []): Types\MailboxesGrantResult
    {
        return Types\MailboxesGrantResult::fromArray(Wire::object($this->callCommand('mailboxes.grant', $params, $options)));
    }

    /**
     * Take someone out of a mailbox.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{address: string, member: string} $params
     *   - `address`: The mailbox’s address.
     *   - `member`: The member’s address.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/mailboxes#mailboxes.revoke
     */
    public function revoke(array $params, array $options = []): Types\MailboxesRevokeResult
    {
        return Types\MailboxesRevokeResult::fromArray(Wire::object($this->callCommand('mailboxes.revoke', $params, $options)));
    }

    /**
     * List every mailbox in the org, and who holds each.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\OrgMailbox>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/mailboxes#mailboxes.all
     */
    public function all(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('mailboxes.all', $params, $options), static fn (mixed $value) => Types\OrgMailbox::fromArray(Wire::object($value)));
    }

    /**
     * Show exactly what deleting a mailbox would destroy.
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
     * @see https://mailset.app/docs/api/mailboxes#mailboxes.deletePlan
     */
    public function deletePlan(array $params, array $options = []): Types\MailboxDeletionPlan
    {
        return Types\MailboxDeletionPlan::fromArray(Wire::object($this->callCommand('mailboxes.deletePlan', $params, $options)));
    }

    /**
     * Delete a mailbox and all its mail for good.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{address: string} $params
     *   - `address`: The mailbox’s address.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/mailboxes#mailboxes.delete
     */
    public function delete(array $params, array $options = []): Types\MailboxesDeleteResult
    {
        return Types\MailboxesDeleteResult::fromArray(Wire::object($this->callCommand('mailboxes.delete', $params, $options)));
    }

    /**
     * Accept or refuse new mail to a mailbox.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{address: string, receiving: bool} $params
     *   - `address`: The mailbox’s address.
     *   - `receiving`: True to accept new mail, false to refuse it.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/mailboxes#mailboxes.receiving
     */
    public function receiving(array $params, array $options = []): Types\MailboxesReceivingResult
    {
        return Types\MailboxesReceivingResult::fromArray(Wire::object($this->callCommand('mailboxes.receiving', $params, $options)));
    }

    /**
     * Let a mailbox its brake paused send again, once you know why it was.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{address: string} $params
     *   - `address`: The mailbox’s address.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/mailboxes#mailboxes.resume
     */
    public function resume(array $params, array $options = []): Types\MailboxesResumeResult
    {
        return Types\MailboxesResumeResult::fromArray(Wire::object($this->callCommand('mailboxes.resume', $params, $options)));
    }

    /**
     * Give a mailbox to one person. Everyone else loses it.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{address: string, to: string} $params
     *   - `address`: The mailbox’s address.
     *   - `to`: The member who gets it, by address.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/mailboxes#mailboxes.reassign
     */
    public function reassign(array $params, array $options = []): Types\MailboxesReassignResult
    {
        return Types\MailboxesReassignResult::fromArray(Wire::object($this->callCommand('mailboxes.reassign', $params, $options)));
    }

    /**
     * Set the name a mailbox’s mail goes out under.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{address: string, name: string} $params
     *   - `address`: The mailbox’s address.
     *   - `name`: The name its mail goes out under. Empty clears it.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/mailboxes#mailboxes.name
     */
    public function name(array $params, array $options = []): Types\MailboxesNameResult
    {
        return Types\MailboxesNameResult::fromArray(Wire::object($this->callCommand('mailboxes.name', $params, $options)));
    }
}
