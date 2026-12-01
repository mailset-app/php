<?php

declare(strict_types=1);

namespace Mailset\Exception;

use Mailset\MailsetException;

/** It clashes with what is already there: `conflict`. */
class ConflictException extends MailsetException
{
}
