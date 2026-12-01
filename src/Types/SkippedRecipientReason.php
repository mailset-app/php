<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * `private_relay`: an Apple Hide My Email address. `disposable`: a temporary
 * inbox. `unsubscribed`: it unsubscribed from this mailbox’s promotional mail.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum SkippedRecipientReason: string
{
    case PrivateRelay = 'private_relay';
    case Disposable = 'disposable';
    case Unsubscribed = 'unsubscribed';
}
