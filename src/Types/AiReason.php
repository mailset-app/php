<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The values of AiReason.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum AiReason: string
{
    case Off = 'off';
    case NoAi = 'no_ai';
    case NotConfigured = 'not_configured';
    case CreditUsed = 'credit_used';
    case KeyFailing = 'key_failing';
    case RateLimited = 'rate_limited';
    case Limit = 'limit';
    case Failed = 'failed';
}
