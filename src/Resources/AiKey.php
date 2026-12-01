<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->ai->key`: set(), remove(), check(). */
class AiKey extends Resource
{
    /**
     * Check and keep the org’s own AI key, and run its AI on it. The CLI reads
     * the key from stdin or a hidden prompt.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{provider: 'anthropic', key: string} $params
     *   - `provider`: Whose key it is: `anthropic`.
     *   - `key`: The key itself. The CLI reads it from stdin or a hidden
     *     prompt, never from a flag.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/ai#ai.key.set
     */
    public function set(array $params, array $options = []): Types\AiSettings
    {
        return Types\AiSettings::fromArray(Wire::object($this->callCommand('ai.key.set', $params, $options)));
    }

    /**
     * Remove the org’s own AI key.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{provider?: 'anthropic'} $params
     *   - `provider`: Whose key it is: `anthropic`. Defaults to "anthropic".
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/ai#ai.key.remove
     */
    public function remove(array $params = [], array $options = []): Types\AiSettings
    {
        return Types\AiSettings::fromArray(Wire::object($this->callCommand('ai.key.remove', $params, $options)));
    }

    /**
     * Try the org’s own AI key again: one that works resumes its AI, one that
     * doesn’t pauses it.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{provider?: 'anthropic'} $params
     *   - `provider`: Whose key it is: `anthropic`. Defaults to "anthropic".
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/ai#ai.key.check
     */
    public function check(array $params = [], array $options = []): Types\AiSettings
    {
        return Types\AiSettings::fromArray(Wire::object($this->callCommand('ai.key.check', $params, $options)));
    }
}
