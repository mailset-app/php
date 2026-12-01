<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->followups`: list(), dismiss(). */
class Followups extends Resource
{
    /**
     * List mail you sent that is waiting for an answer.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\FollowUp>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/followups#followups.list
     */
    public function list(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('followups.list', $params, $options), static fn (mixed $value) => Types\FollowUp::fromArray(Wire::object($value)));
    }

    /**
     * Stop reminding you about a conversation.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{id: string} $params
     *   - `id`: The conversation’s id.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/followups#followups.dismiss
     */
    public function dismiss(array $params, array $options = []): Types\FollowupsDismissResult
    {
        return Types\FollowupsDismissResult::fromArray(Wire::object($this->callCommand('followups.dismiss', $params, $options)));
    }
}
