<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * Why it couldn’t: no reports naming senders, or nothing it left shows in one.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum LeftoverProviderUnchecked: string
{
    case NoReports = 'no_reports';
    case Unrecognizable = 'unrecognizable';
}
