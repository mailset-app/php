<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->orgs`: list(), rename(). */
class Orgs extends Resource
{
    /**
     * List your orgs.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\OrgRef>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/orgs#orgs.list
     */
    public function list(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('orgs.list', $params, $options), static fn (mixed $value) => Types\OrgRef::fromArray(Wire::object($value)));
    }

    /**
     * Rename the org.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{name: string} $params
     *   - `name`: The org’s new name, up to 80 characters.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/orgs#orgs.rename
     */
    public function rename(array $params, array $options = []): Types\OrgRef
    {
        return Types\OrgRef::fromArray(Wire::object($this->callCommand('orgs.rename', $params, $options)));
    }
}
