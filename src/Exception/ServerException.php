<?php

declare(strict_types=1);

namespace Mailset\Exception;

use Mailset\MailsetException;

/** Mailset failed on its side: `internal`. Calls were tried again first. */
class ServerException extends MailsetException
{
}
