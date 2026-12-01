<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * Why it wasn’t taken. `suppressed`: the address bounced or reported spam from
 * this domain before. `invalid`: the message is wrong, or the address can’t or
 * won’t get it. `paused`: the domain is paused or isn’t ready.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum SendingRefusal: string
{
    case Suppressed = 'suppressed';
    case Invalid = 'invalid';
    case Paused = 'paused';
}
