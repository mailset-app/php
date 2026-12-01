<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * Where an open conversation shows beside the list: `none`, `right` or
 * `below`.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum SettingsReadingPane: string
{
    case None = 'none';
    case Right = 'right';
    case Below = 'below';
}
