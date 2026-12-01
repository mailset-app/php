<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The values of SendRefusal.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum SendRefusal: string
{
    case DomainPending = 'domain_pending';
    case DomainBlocked = 'domain_blocked';
    case ProviderRefused = 'provider_refused';
    case Recipient = 'recipient';
    case MailDomain = 'mail_domain';
    case SeatCharge = 'seat_charge';
}
