<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->devices`: list(), revoke(), revokeOthers(). */
class Devices extends Resource
{
    /**
     * List your signed-in devices.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\Device>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/devices#devices.list
     */
    public function list(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('devices.list', $params, $options), static fn (mixed $value) => Types\Device::fromArray(Wire::object($value)));
    }

    /**
     * Sign a device out for good.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{id: string} $params
     *   - `id`: The device’s id, from `devices list`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/devices#devices.revoke
     */
    public function revoke(array $params, array $options = []): Types\DevicesRevokeResult
    {
        return Types\DevicesRevokeResult::fromArray(Wire::object($this->callCommand('devices.revoke', $params, $options)));
    }

    /**
     * Sign out every device but this one. App keys and API tokens stay.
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
     * @see https://mailset.app/docs/api/devices#devices.revokeOthers
     */
    public function revokeOthers(array $params = [], array $options = []): Types\DevicesRevokeOthersResult
    {
        return Types\DevicesRevokeOthersResult::fromArray(Wire::object($this->callCommand('devices.revokeOthers', $params, $options)));
    }
}
