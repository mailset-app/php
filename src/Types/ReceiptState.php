<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * `sent`: it went, or every recipient was skipped and nothing is left to do.
 * `queued`: Mailset holds it and sends it at `sendAt`.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum ReceiptState: string
{
    case Sent = 'sent';
    case Queued = 'queued';
}
