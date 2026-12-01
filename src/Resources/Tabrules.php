<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->tabrules`: list(), add(), remove(). */
class Tabrules extends Resource
{
    /**
     * List the senders and domains you always file in a tab.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\TabRule>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/tabrules#tabrules.list
     */
    public function list(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('tabrules.list', $params, $options), static fn (mixed $value) => Types\TabRule::fromArray(Wire::object($value)));
    }

    /**
     * Always file a sender or domain in a tab.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{
     *     match: string,
     *     tab: 'primary'|'updates'|'newsletters'|'promotions',
     * } $params
     *   - `match`: A sender’s address, or a domain.
     *   - `tab`: The tab their mail goes to.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/tabrules#tabrules.add
     */
    public function add(array $params, array $options = []): Types\TabRule
    {
        return Types\TabRule::fromArray(Wire::object($this->callCommand('tabrules.add', $params, $options)));
    }

    /**
     * Stop always filing a sender or domain in a tab.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{match: string} $params
     *   - `match`: The sender’s address or domain, as it was added.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/tabrules#tabrules.remove
     */
    public function remove(array $params, array $options = []): Types\TabrulesRemoveResult
    {
        return Types\TabrulesRemoveResult::fromArray(Wire::object($this->callCommand('tabrules.remove', $params, $options)));
    }
}
