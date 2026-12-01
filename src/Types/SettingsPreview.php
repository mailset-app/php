<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * What a notification shows: the sender and subject (`full`), only the
 * `sender`, or `none`.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum SettingsPreview: string
{
    case Full = 'full';
    case Sender = 'sender';
    case None = 'none';
}
