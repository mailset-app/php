<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The values of BrandLogoProviderId.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum BrandLogoProviderId: string
{
    case Yahoo = 'yahoo';
    case Fastmail = 'fastmail';
    case Gmail = 'gmail';
    case Apple = 'apple';
}
