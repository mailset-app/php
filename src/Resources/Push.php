<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->push`: list(), remove(), test(). */
class Push extends Resource
{
    /**
     * List the devices that get push notifications.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\PushDevice>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/push#push.list
     */
    public function list(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('push.list', $params, $options), static fn (mixed $value) => Types\PushDevice::fromArray(Wire::object($value)));
    }

    /**
     * Stop push to a device.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{id: string} $params
     *   - `id`: The device’s id, from `push list`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/push#push.remove
     */
    public function remove(array $params, array $options = []): Types\PushRemoveResult
    {
        return Types\PushRemoveResult::fromArray(Wire::object($this->callCommand('push.remove', $params, $options)));
    }

    /**
     * Send a test notification to your devices, or one with id.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{id?: string} $params
     *   - `id`: Only this device, by its id from `push list`. Left out: all
     *     of yours.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/push#push.test
     */
    public function test(array $params = [], array $options = []): Types\PushTest
    {
        return Types\PushTest::fromArray(Wire::object($this->callCommand('push.test', $params, $options)));
    }
}
