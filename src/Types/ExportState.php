<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The values of ExportState.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum ExportState: string
{
    case Running = 'running';
    case Ready = 'ready';
    case Failed = 'failed';
    case Cancelled = 'cancelled';
}
