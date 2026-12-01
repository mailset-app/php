<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The values of DomainConnectService.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum DomainConnectService: string
{
    case Mail = 'mail';
    case Sending = 'sending';
    case Tracking = 'tracking';
    case Park = 'park';
    case Logo = 'logo';
}
