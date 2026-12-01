<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * Forwarding rules: allowed with a `passkey` check, or `never`.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum SettingsForwarding: string
{
    case Passkey = 'passkey';
    case Never = 'never';
}
