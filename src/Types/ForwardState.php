<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The values of ForwardState.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum ForwardState: string
{
    case None = 'none';
    case Pending = 'pending';
    case Active = 'active';
    case Failing = 'failing';
    case Held = 'held';
    case Blocked = 'blocked';
}
