<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The values of VacationState.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum VacationState: string
{
    case Off = 'off';
    case Scheduled = 'scheduled';
    case Ended = 'ended';
    case Held = 'held';
    case Active = 'active';
}
