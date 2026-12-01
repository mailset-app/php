<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The values of SenderAccountGoogle.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum SenderAccountGoogle: string
{
    case User = 'user';
    case Alias = 'alias';
    case None = 'none';
    case DomainMissing = 'domain_missing';
    case DomainUnverified = 'domain_unverified';
    case DomainPending = 'domain_pending';
    case Unknown = 'unknown';
}
