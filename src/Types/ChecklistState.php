<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The values of ChecklistState.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum ChecklistState: string
{
    case Ok = 'ok';
    case Todo = 'todo';
    case Manual = 'manual';
    case Info = 'info';
}
