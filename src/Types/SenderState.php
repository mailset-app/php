<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The values of SenderState.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum SenderState: string
{
    case New = 'new';
    case Allowed = 'allowed';
    case Blocked = 'blocked';
}
