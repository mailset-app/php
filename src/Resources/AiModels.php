<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->ai->models`: get(), set(). */
class AiModels extends Resource
{
    /**
     * Show the model each AI feature uses, a month of each at your volume, and
     * this month’s credit.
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
     * @see https://mailset.app/docs/api/ai#ai.models
     */
    public function get(array $params = [], array $options = []): Types\AiSettings
    {
        return Types\AiSettings::fromArray(Wire::object($this->callCommand('ai.models', $params, $options)));
    }

    /**
     * Pick the model one AI feature uses on the org’s own key (model default
     * goes back to Mailset’s pick).
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{feature: string, model: string} $params
     *   - `feature`: The feature: `sorting`, `phishing`, `summaries`,
     *     `replies`, `drafts`, `followups`, `ask` or `chat`.
     *   - `model`: The model’s id, from `ai models`, or `default` for
     *     Mailset’s pick.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/ai#ai.models.set
     */
    public function set(array $params, array $options = []): Types\AiSettings
    {
        return Types\AiSettings::fromArray(Wire::object($this->callCommand('ai.models.set', $params, $options)));
    }
}
