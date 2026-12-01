<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * What it does that looks like fraud: a `lookalike` domain, a `payment` ask, a
 * request for `credentials`, or a risky `attachment`.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum PhishingWarningReason: string
{
    case Lookalike = 'lookalike';
    case Payment = 'payment';
    case Credentials = 'credentials';
    case Attachment = 'attachment';
}
