<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The values of MxCertificateState.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum MxCertificateState: string
{
    case Ok = 'ok';
    case Expiring = 'expiring';
    case Failing = 'failing';
    case Unknown = 'unknown';
}
