<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The values of SendingDomainState.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum SendingDomainState: string
{
    case Pending = 'pending';
    case Ready = 'ready';
    case Failing = 'failing';
    case Paused = 'paused';
}
