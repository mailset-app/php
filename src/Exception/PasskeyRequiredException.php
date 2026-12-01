<?php

declare(strict_types=1);

namespace Mailset\Exception;

use Mailset\MailsetException;

/** It needs a passkey approval: `step_up_required`. `$purpose` says what to approve; see `Client::$approvals`, or pass `onApproval` to the client. */
class PasskeyRequiredException extends MailsetException
{
}
