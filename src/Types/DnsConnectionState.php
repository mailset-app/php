<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * `broken`: Cloudflare refused the grant, so records go in by hand until it’s
 * connected again.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum DnsConnectionState: string
{
    case Connected = 'connected';
    case Broken = 'broken';
}
