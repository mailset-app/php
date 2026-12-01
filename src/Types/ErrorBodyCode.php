<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * What kind of refusal it is. The HTTP status follows from it.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum ErrorBodyCode: string
{
    case InvalidInput = 'invalid_input';
    case Unauthorized = 'unauthorized';
    case StepUpRequired = 'step_up_required';
    case Forbidden = 'forbidden';
    case NotFound = 'not_found';
    case Conflict = 'conflict';
    case Expired = 'expired';
    case LimitReached = 'limit_reached';
    case Unavailable = 'unavailable';
    case Internal = 'internal';
}
