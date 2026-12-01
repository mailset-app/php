<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The values of ImportState.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum ImportState: string
{
    case Connecting = 'connecting';
    case Listing = 'listing';
    case Copying = 'copying';
    case Done = 'done';
    case Failed = 'failed';
    case Cancelled = 'cancelled';
}
