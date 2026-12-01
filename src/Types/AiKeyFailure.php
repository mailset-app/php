<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * Why the key stopped working: `invalid`, or `no_credit` left on it. Null
 * while it works.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum AiKeyFailure: string
{
    case Invalid = 'invalid';
    case NoCredit = 'no_credit';
}
