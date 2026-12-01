<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * How the inbox is cut up: `sections`, `tabs`, unread first (`unread`) or
 * starred first (`starred`).
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum SettingsInboxType: string
{
    case Sections = 'sections';
    case Tabs = 'tabs';
    case Unread = 'unread';
    case Starred = 'starred';
}
