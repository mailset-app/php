<?php

declare(strict_types=1);

namespace Mailset\Exception;

use Mailset\MailsetException;

/** The input is wrong: `invalid_input`. `$issues` says which field and why. */
class InvalidRequestException extends MailsetException
{
}
