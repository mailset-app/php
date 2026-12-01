<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * `running`, `done` or `failed`.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum RuleRunState: string
{
    case Running = 'running';
    case Done = 'done';
    case Failed = 'failed';
}
