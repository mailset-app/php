<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The values of SendingState.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum SendingState: string
{
    case Pending = 'pending';
    case Ready = 'ready';
    case Blocked = 'blocked';
}
