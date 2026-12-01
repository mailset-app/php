<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * Which new mail notifies you: `all`, `important`, only mail from `people`, or
 * `none`.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum SettingsNotify: string
{
    case All = 'all';
    case Important = 'important';
    case People = 'people';
    case None = 'none';
}
