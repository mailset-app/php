<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->aliases`: list(), add(), remove(). */
class Aliases extends Resource
{
    /**
     * List an org’s aliases.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role:
     * member or above.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\Alias>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/aliases#aliases.list
     */
    public function list(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('aliases.list', $params, $options), static fn (mixed $value) => Types\Alias::fromArray(Wire::object($value)));
    }

    /**
     * Send an address, or *@domain, to a mailbox.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{alias: string, mailbox: string} $params
     *   - `alias`: The address to add, or `*@domain` for everything else at
     *     a domain.
     *   - `mailbox`: The mailbox its mail goes into.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/aliases#aliases.add
     */
    public function add(array $params, array $options = []): Types\Alias
    {
        return Types\Alias::fromArray(Wire::object($this->callCommand('aliases.add', $params, $options)));
    }

    /**
     * Remove an alias.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{alias: string} $params
     *   - `alias`: The alias’s address, or `*@domain`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/aliases#aliases.remove
     */
    public function remove(array $params, array $options = []): Types\AliasesRemoveResult
    {
        return Types\AliasesRemoveResult::fromArray(Wire::object($this->callCommand('aliases.remove', $params, $options)));
    }
}
