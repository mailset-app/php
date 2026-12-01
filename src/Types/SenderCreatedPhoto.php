<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * `none`: no photo was given. `failed`: the user exists, and the photo didn’t
 * go.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum SenderCreatedPhoto: string
{
    case Set = 'set';
    case None = 'none';
    case Failed = 'failed';
}
