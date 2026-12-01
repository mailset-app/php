<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * `never` wins if anyone in the mailbox, or any org admin or owner, chose it.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum ForwardPolicy: string
{
    case Passkey = 'passkey';
    case Never = 'never';
}
