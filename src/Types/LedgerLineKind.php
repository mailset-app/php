<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The values of LedgerLineKind.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum LedgerLineKind: string
{
    case Topup = 'topup';
    case AutoTopup = 'auto_topup';
    case Ai = 'ai';
    case Storage = 'storage';
    case Emails = 'emails';
    case Expiry = 'expiry';
}
