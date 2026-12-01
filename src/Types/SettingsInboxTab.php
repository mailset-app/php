<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The values of SettingsInboxTab.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum SettingsInboxTab: string
{
    case Primary = 'primary';
    case Updates = 'updates';
    case Newsletters = 'newsletters';
    case Promotions = 'promotions';
    case Receipts = 'receipts';
    case Notifications = 'notifications';
}
