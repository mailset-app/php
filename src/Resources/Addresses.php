<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->addresses`: default(). */
class Addresses extends Resource
{
    /**
     * Choose the address new mail goes out from.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{address: string} $params
     *   - `address`: One of your addresses.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/addresses#addresses.default
     */
    public function default(array $params, array $options = []): Types\AddressesDefaultResult
    {
        return Types\AddressesDefaultResult::fromArray(Wire::object($this->callCommand('addresses.default', $params, $options)));
    }
}
