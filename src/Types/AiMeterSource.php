<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * Whose key paid: an org’s own key is worth nothing to Mailset.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum AiMeterSource: string
{
    case Mailset = 'mailset';
    case Own = 'own';
}
