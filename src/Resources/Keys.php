<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->keys`: list(), revoke(), renew(), resume(), update(). */
class Keys extends Resource
{
    /**
     * List your app keys: what each sends as, and when it was last used.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\KeyStatus>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/keys#keys.list
     */
    public function list(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('keys.list', $params, $options), static fn (mixed $value) => Types\KeyStatus::fromArray(Wire::object($value)));
    }

    /**
     * Revoke an app key. Its server can’t send with it any more.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{id: string} $params
     *   - `id`: The app’s id, from `keys list`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/keys#keys.revoke
     */
    public function revoke(array $params, array $options = []): Types\KeysRevokeResult
    {
        return Types\KeysRevokeResult::fromArray(Wire::object($this->callCommand('keys.revoke', $params, $options)));
    }

    /**
     * Keep an app key working for 90 more days, with the same key.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. May need a
     * passkey approval.
     *
     * @param array{id: string} $params
     *   - `id`: The app’s id, from `keys list`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/keys#keys.renew
     */
    public function renew(array $params, array $options = []): Types\KeysRenewResult
    {
        return Types\KeysRenewResult::fromArray(Wire::object($this->callCommand('keys.renew', $params, $options)));
    }

    /**
     * Let an app key its brake paused send again, once you know why it was.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. May need a
     * passkey approval.
     *
     * @param array{id: string} $params
     *   - `id`: The app’s id, from `keys list`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/keys#keys.resume
     */
    public function resume(array $params, array $options = []): Types\KeysResumeResult
    {
        return Types\KeysResumeResult::fromArray(Wire::object($this->callCommand('keys.resume', $params, $options)));
    }

    /**
     * Change the From addresses a domain key sends as.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. May need a
     * passkey approval.
     *
     * @param array{id: string, from?: list<string>, anyAddress?: true} $params
     *   - `id`: The key’s id, from `keys list`.
     *   - `from`: The From addresses it may send as from now on, all on its
     *     domain. 1 to 25.
     *   - `anyAddress`: Any address on its domain instead: only for a domain
     *     where nobody has a mailbox. Always true.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/keys#keys.update
     */
    public function update(array $params, array $options = []): Types\KeyStatus
    {
        return Types\KeyStatus::fromArray(Wire::object($this->callCommand('keys.update', $params, $options)));
    }
}
