<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->dns`: status(), connect(), disconnect(). */
class Dns extends Resource
{
    /**
     * Whether the org’s own Cloudflare is connected, the accounts and zones it
     * sees, and whose token writes each domain.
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
     * @see https://mailset.app/docs/api/dns#dns.status
     */
    public function status(array $params = [], array $options = []): Types\DnsStatus
    {
        return Types\DnsStatus::fromArray(Wire::object($this->callCommand('dns.status', $params, $options)));
    }

    /**
     * Let Mailset write your domains’ DNS records in your own Cloudflare:
     * cloudflare (gives a Mailset page to open, signed in).
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{provider: 'cloudflare'} $params
     *   - `provider`: The DNS provider to connect: `cloudflare`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/dns#dns.connect
     */
    public function connect(array $params, array $options = []): Types\DnsConnectResult
    {
        return Types\DnsConnectResult::fromArray(Wire::object($this->callCommand('dns.connect', $params, $options)));
    }

    /**
     * End Mailset’s access to your Cloudflare at Cloudflare, and go back to
     * adding records by hand.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/dns#dns.disconnect
     */
    public function disconnect(array $params = [], array $options = []): Types\DnsDisconnectResult
    {
        return Types\DnsDisconnectResult::fromArray(Wire::object($this->callCommand('dns.disconnect', $params, $options)));
    }
}
