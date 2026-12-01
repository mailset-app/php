<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->hooks`: get(), set(), rotate(), remove(), test(). */
class Hooks extends Resource
{
    /**
     * Show where your products’ mail events go, and what waits for the hook.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/hooks#hooks.get
     */
    public function get(array $params = [], array $options = []): Types\HookStatus
    {
        return Types\HookStatus::fromArray(Wire::object($this->callCommand('hooks.get', $params, $options)));
    }

    /**
     * Send events for your products’ mail to a webhook.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{url: string} $params
     *   - `url`: Where Mailset posts the events: https, port 443, on a
     *     public host name.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/hooks#hooks.set
     */
    public function set(array $params, array $options = []): Types\HookSecret
    {
        return Types\HookSecret::fromArray(Wire::object($this->callCommand('hooks.set', $params, $options)));
    }

    /**
     * A new signing secret for the products’ hook; the old one stops.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/hooks#hooks.rotate
     */
    public function rotate(array $params = [], array $options = []): Types\HookSecret
    {
        return Types\HookSecret::fromArray(Wire::object($this->callCommand('hooks.rotate', $params, $options)));
    }

    /**
     * Stop sending product mail events; what was waiting is dropped.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/hooks#hooks.remove
     */
    public function remove(array $params = [], array $options = []): Types\HooksRemoveResult
    {
        return Types\HooksRemoveResult::fromArray(Wire::object($this->callCommand('hooks.remove', $params, $options)));
    }

    /**
     * Post one signed test event to the products’ hook now.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/hooks#hooks.test
     */
    public function test(array $params = [], array $options = []): Types\HookTest
    {
        return Types\HookTest::fromArray(Wire::object($this->callCommand('hooks.test', $params, $options)));
    }
}
