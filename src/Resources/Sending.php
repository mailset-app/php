<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Transport;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->sending`: submit(), status(), ->domains, ->suppressions. */
class Sending extends Resource
{
    use \Mailset\Concerns\SubmitsSending;

    /**
     * `$mailset->sending->domains`: add(), check(), list(), remove(), route(),
     * resume().
     */
    public readonly SendingDomains $domains;

    /** `$mailset->sending->suppressions`: list(), remove(). */
    public readonly SendingSuppressions $suppressions;

    /** @internal Made by the client. */
    public function __construct(Transport $transport)
    {
        parent::__construct($transport);
        $this->domains = new SendingDomains($transport);
        $this->suppressions = new SendingSuppressions($transport);
    }

    /**
     * Show your org’s sending limits, and whether it is paused.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role:
     * member or above.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/sending#sending.status
     */
    public function status(array $params = [], array $options = []): Types\SendingStatus
    {
        return Types\SendingStatus::fromArray(Wire::object($this->callCommand('sending.status', $params, $options)));
    }
}
