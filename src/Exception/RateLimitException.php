<?php

declare(strict_types=1);

namespace Mailset\Exception;

use Mailset\MailsetException;

/** A limit holds it: `limit_reached`. With a `deliverBy`, `$retryAt` says the soonest it could go. */
class RateLimitException extends MailsetException
{
}
