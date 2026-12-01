<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * Where it was, so the move can be undone.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum TrashedThreadFrom: string
{
    case Inbox = 'inbox';
    case Archived = 'archived';
}
