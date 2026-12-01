<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The values of SendingRecordPurpose.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum SendingRecordPurpose: string
{
    case Dkim = 'dkim';
    case Dkim2 = 'dkim2';
    case Bounce = 'bounce';
    case Tracking = 'tracking';
    case Mx = 'mx';
}
