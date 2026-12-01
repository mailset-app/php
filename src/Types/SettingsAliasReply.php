<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The address a reply goes from: the one the mail reached (`received`), or
 * your `default` address.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum SettingsAliasReply: string
{
    case Received = 'received';
    case Default = 'default';
}
