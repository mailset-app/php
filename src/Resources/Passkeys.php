<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->passkeys`: list(), remove(). */
class Passkeys extends Resource
{
    /**
     * List your passkeys.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\Passkey>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/passkeys#passkeys.list
     */
    public function list(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('passkeys.list', $params, $options), static fn (mixed $value) => Types\Passkey::fromArray(Wire::object($value)));
    }

    /**
     * Remove a passkey.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. May need a
     * passkey approval.
     *
     * @param array{id: string} $params
     *   - `id`: The passkey’s id, from `passkeys list`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/passkeys#passkeys.remove
     */
    public function remove(array $params, array $options = []): Types\PasskeysRemoveResult
    {
        return Types\PasskeysRemoveResult::fromArray(Wire::object($this->callCommand('passkeys.remove', $params, $options)));
    }
}
