<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The values of DomainStatus.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum DomainStatus: string
{
    case Pending = 'pending';
    case Receiving = 'receiving';
    case Ready = 'ready';
    case Parked = 'parked';
}
