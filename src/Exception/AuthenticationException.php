<?php

declare(strict_types=1);

namespace Mailset\Exception;

use Mailset\MailsetException;

/** The credential, or a webhook’s signature, isn’t valid: `unauthorized`. */
class AuthenticationException extends MailsetException
{
}
