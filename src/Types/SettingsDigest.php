<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * A summary of new mail filed in your inbox: `off`, `daily` or `weekly`.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum SettingsDigest: string
{
    case Off = 'off';
    case Daily = 'daily';
    case Weekly = 'weekly';
}
