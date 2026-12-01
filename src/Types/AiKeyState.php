<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * failing: the provider refused it, and the org’s AI is paused until it’s
 * fixed.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum AiKeyState: string
{
    case Ok = 'ok';
    case Failing = 'failing';
}
