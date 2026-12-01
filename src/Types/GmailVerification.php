<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The values of GmailVerification.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum GmailVerification: string
{
    case NotAdded = 'not_added';
    case Unverified = 'unverified';
    case Verified = 'verified';
    case NoAccess = 'no_access';
}
