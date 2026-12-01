<?php

declare(strict_types=1);

namespace Mailset\Exception;

use Mailset\MailsetException;

/** What the call names doesn’t exist, or this credential can’t see it: `not_found`. */
class NotFoundException extends MailsetException
{
}
