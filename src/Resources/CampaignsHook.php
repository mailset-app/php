<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->campaigns->hook`: set(), rotate(). */
class CampaignsHook extends Resource
{
    /**
     * Where events go.
     *
     * A MAILSET_KEY with the campaigns grant, or a MAILSET_TOKEN. Role: admin
     * or above.
     *
     * @param array{url: string} $params
     *   - `url`: Where events are POSTed: an https URL on a public host
     *     name.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/campaigns#campaigns.hook.set
     */
    public function set(array $params, array $options = []): Types\CampaignHookSecret
    {
        return Types\CampaignHookSecret::fromArray(Wire::object($this->callCommand('campaigns.hook.set', $params, $options)));
    }

    /**
     * A new signing secret for the hook; the old one stops.
     *
     * A MAILSET_KEY with the campaigns grant, or a MAILSET_TOKEN. Role: admin
     * or above.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/campaigns#campaigns.hook.rotate
     */
    public function rotate(array $params = [], array $options = []): Types\CampaignHookSecret
    {
        return Types\CampaignHookSecret::fromArray(Wire::object($this->callCommand('campaigns.hook.rotate', $params, $options)));
    }
}
