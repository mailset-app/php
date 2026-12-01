<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/**
 * `$mailset->account`: deactivate(), deletionPlan(), delete(),
 * cancelDeletion().
 */
class Account extends Resource
{
    /**
     * Deactivate your account: you can’t sign in, your mail stays.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. May need a
     * passkey approval.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/account#account.deactivate
     */
    public function deactivate(array $params = [], array $options = []): Types\AccountDeactivateResult
    {
        return Types\AccountDeactivateResult::fromArray(Wire::object($this->callCommand('account.deactivate', $params, $options)));
    }

    /**
     * Show what deleting your account would remove, and what stays.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/account#account.deletionPlan
     */
    public function deletionPlan(array $params = [], array $options = []): Types\DeletionPlan
    {
        return Types\DeletionPlan::fromArray(Wire::object($this->callCommand('account.deletionPlan', $params, $options)));
    }

    /**
     * Delete your account, after a grace period you can cancel in.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. May need a
     * passkey approval.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/account#account.delete
     */
    public function delete(array $params = [], array $options = []): Types\DeletionPlan
    {
        return Types\DeletionPlan::fromArray(Wire::object($this->callCommand('account.delete', $params, $options)));
    }

    /**
     * Stop your account from being deleted.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/account#account.cancelDeletion
     */
    public function cancelDeletion(array $params = [], array $options = []): Types\DeletionPlan
    {
        return Types\DeletionPlan::fromArray(Wire::object($this->callCommand('account.cancelDeletion', $params, $options)));
    }
}
