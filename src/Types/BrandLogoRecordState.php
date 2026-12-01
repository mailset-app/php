<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The values of BrandLogoRecordState.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum BrandLogoRecordState: string
{
    case None = 'none';
    case Live = 'live';
    case Missing = 'missing';
    case Wrong = 'wrong';
}
