<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * Remote images in mail: `ask` before showing them, or `always` show them.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum SettingsImages: string
{
    case Ask = 'ask';
    case Always = 'always';
}
