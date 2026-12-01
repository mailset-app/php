<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * `live`: the zone’s own nameservers answer it. `missing`: not yet.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum VerificationState: string
{
    case Live = 'live';
    case Missing = 'missing';
}
