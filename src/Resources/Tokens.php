<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->tokens`: list(), create(), revoke(). */
class Tokens extends Resource
{
    /**
     * List your API tokens.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\Token>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/tokens#tokens.list
     */
    public function list(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('tokens.list', $params, $options), static fn (mixed $value) => Types\Token::fromArray(Wire::object($value)));
    }

    /**
     * Create an API token. It is shown once.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. May need a
     * passkey approval.
     *
     * @param array{name: string} $params
     *   - `name`: A name to tell it by, up to 64 characters.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/tokens#tokens.create
     */
    public function create(array $params, array $options = []): Types\TokensCreateResult
    {
        return Types\TokensCreateResult::fromArray(Wire::object($this->callCommand('tokens.create', $params, $options)));
    }

    /**
     * Revoke an API token.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{id: string} $params
     *   - `id`: The token’s id, from `tokens list`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/tokens#tokens.revoke
     */
    public function revoke(array $params, array $options = []): Types\TokensRevokeResult
    {
        return Types\TokensRevokeResult::fromArray(Wire::object($this->callCommand('tokens.revoke', $params, $options)));
    }
}
