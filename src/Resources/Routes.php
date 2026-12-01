<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->routes`: list(), add(), check(), apply(), rotate(), remove(). */
class Routes extends Resource
{
    /**
     * List the inbound routes: domains whose mail goes to a webhook.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\Route>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/routes#routes.list
     */
    public function list(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('routes.list', $params, $options), static fn (mixed $value) => Types\Route::fromArray(Wire::object($value)));
    }

    /**
     * Send every message to a subdomain to a webhook.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{domain: string, url: string} $params
     *   - `domain`: The route’s domain: every address at it goes to the
     *     hook.
     *   - `url`: Where each message is POSTed: an https URL on a public host
     *     name.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/routes#routes.add
     */
    public function add(array $params, array $options = []): Types\RouteWithSecret
    {
        return Types\RouteWithSecret::fromArray(Wire::object($this->callCommand('routes.add', $params, $options)));
    }

    /**
     * Check that a route’s MX points at Mailset.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{domain: string} $params
     *   - `domain`: The route’s domain: every address at it goes to the
     *     hook.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/routes#routes.check
     */
    public function check(array $params, array $options = []): Types\Route
    {
        return Types\Route::fromArray(Wire::object($this->callCommand('routes.check', $params, $options)));
    }

    /**
     * Write a route’s MX to its DNS host.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{domain: string} $params
     *   - `domain`: The route’s domain: every address at it goes to the
     *     hook.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/routes#routes.apply
     */
    public function apply(array $params, array $options = []): Types\Route
    {
        return Types\Route::fromArray(Wire::object($this->callCommand('routes.apply', $params, $options)));
    }

    /**
     * Make a route a new signing secret; the old one stops at once.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{domain: string} $params
     *   - `domain`: The route’s domain: every address at it goes to the
     *     hook.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/routes#routes.rotate
     */
    public function rotate(array $params, array $options = []): Types\RouteWithSecret
    {
        return Types\RouteWithSecret::fromArray(Wire::object($this->callCommand('routes.rotate', $params, $options)));
    }

    /**
     * Remove a route; mail still waiting for its hook is dropped.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{domain: string} $params
     *   - `domain`: The route’s domain: every address at it goes to the
     *     hook.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/routes#routes.remove
     */
    public function remove(array $params, array $options = []): Types\RoutesRemoveResult
    {
        return Types\RoutesRemoveResult::fromArray(Wire::object($this->callCommand('routes.remove', $params, $options)));
    }
}
