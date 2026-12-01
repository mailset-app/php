<?php

declare(strict_types=1);

namespace Mailset\Exception;

use Mailset\MailsetException;

/** This credential may not do that: `forbidden`. `$needs` says which credential, and grant, can. */
class PermissionException extends MailsetException
{
}
