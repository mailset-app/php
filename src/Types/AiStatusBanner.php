<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The most pressing banner among this person’s orgs: a failing key first.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum AiStatusBanner: string
{
    case NoAi = 'no_ai';
    case CreditUsed = 'credit_used';
    case KeyFailing = 'key_failing';
}
