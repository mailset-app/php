<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The values of DeviceKind.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum DeviceKind: string
{
    case Browser = 'browser';
    case Cli = 'cli';
    case Token = 'token';
    case App = 'app';
    case Phone = 'phone';
}
