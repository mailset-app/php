<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * How times read: 24-hour (18:00) or 12-hour (6:00 PM).
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum SettingsTimeFormat: string
{
    case Value24h = '24h';
    case Value12h = '12h';
}
