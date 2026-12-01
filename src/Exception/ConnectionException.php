<?php

declare(strict_types=1);

namespace Mailset\Exception;

use Mailset\MailsetException;

/** Mailset couldn’t be reached, or didn’t answer as Mailset: `unavailable`. Calls were tried again first. */
class ConnectionException extends MailsetException
{
}
