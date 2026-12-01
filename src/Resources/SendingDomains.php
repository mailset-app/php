<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/**
 * `$mailset->sending->domains`: add(), check(), list(), remove(), route(),
 * resume().
 */
class SendingDomains extends Resource
{
    /**
     * Add a sending domain, with a tracking domain or without.
     *
     * A MAILSET_KEY with the campaigns grant, or a MAILSET_TOKEN. Role: admin
     * or above.
     *
     * @param array{domain: string, trackingDomain?: string|null} $params
     *   - `domain`: The sending domain, such as `news.example.com`.
     *   - `trackingDomain`: Where its links and opens go: a CNAME to
     *     Mailset’s link host, on the same registered domain. Left out, its
     *     mail is never tracked, and the domain may be the registered domain
     *     itself (`example.com`), for replies sent as its support address.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/sending#sending.domains.add
     */
    public function add(array $params, array $options = []): Types\SendingDomain
    {
        return Types\SendingDomain::fromArray(Wire::object($this->callCommand('sending.domains.add', $params, $options)));
    }

    /**
     * Check a sending domain’s records and certificate now.
     *
     * A MAILSET_KEY with the campaigns grant, or a MAILSET_TOKEN. Role: admin
     * or above.
     *
     * @param array{domain: string} $params
     *   - `domain`: The sending domain, such as `news.example.com`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/sending#sending.domains.check
     */
    public function check(array $params, array $options = []): Types\SendingDomain
    {
        return Types\SendingDomain::fromArray(Wire::object($this->callCommand('sending.domains.check', $params, $options)));
    }

    /**
     * List the sending domains, their checks and records.
     *
     * A MAILSET_KEY with the campaigns grant, or a MAILSET_TOKEN. Role: admin
     * or above.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\SendingDomain>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/sending#sending.domains.list
     */
    public function list(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('sending.domains.list', $params, $options), static fn (mixed $value) => Types\SendingDomain::fromArray(Wire::object($value)));
    }

    /**
     * Remove a sending domain; mail still waiting is dropped.
     *
     * A MAILSET_KEY with the campaigns grant, or a MAILSET_TOKEN. Role: admin
     * or above.
     *
     * @param array{domain: string} $params
     *   - `domain`: The sending domain, such as `news.example.com`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/sending#sending.domains.remove
     */
    public function remove(array $params, array $options = []): Types\SendingDomainsRemoveResult
    {
        return Types\SendingDomainsRemoveResult::fromArray(Wire::object($this->callCommand('sending.domains.remove', $params, $options)));
    }

    /**
     * Send every message to a sending domain to a webhook.
     *
     * A MAILSET_KEY with the campaigns grant, or a MAILSET_TOKEN. Role: admin
     * or above.
     *
     * @param array{domain: string, url: string} $params
     *   - `domain`: The sending domain, such as `news.example.com`.
     *   - `url`: Where every message to the domain is POSTed: an https URL
     *     on a public host name.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/sending#sending.domains.route
     */
    public function route(array $params, array $options = []): Types\SendingDomainRouted
    {
        return Types\SendingDomainRouted::fromArray(Wire::object($this->callCommand('sending.domains.route', $params, $options)));
    }

    /**
     * Let a sending domain its brake paused send again, once you know why it
     * was.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: owner
     * or above. May need a passkey approval.
     *
     * @param array{domain: string} $params
     *   - `domain`: The sending domain, such as `news.example.com`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/sending#sending.domains.resume
     */
    public function resume(array $params, array $options = []): Types\SendingDomain
    {
        return Types\SendingDomain::fromArray(Wire::object($this->callCommand('sending.domains.resume', $params, $options)));
    }
}
