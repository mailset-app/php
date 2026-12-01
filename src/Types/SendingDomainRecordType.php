<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The record’s type.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum SendingDomainRecordType: string
{
    case Cname = 'CNAME';
    case Txt = 'TXT';
    case Mx = 'MX';
}
