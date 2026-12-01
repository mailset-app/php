<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The values of UnsubscribeState.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum UnsubscribeState: string
{
    case Pending = 'pending';
    case Sent = 'sent';
    case Failed = 'failed';
    case None = 'none';
}
