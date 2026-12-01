<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The values of Place.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum Place: string
{
    case Inbox = 'inbox';
    case Archived = 'archived';
    case Trash = 'trash';
    case Junk = 'junk';
}
