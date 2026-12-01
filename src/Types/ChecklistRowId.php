<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The values of ChecklistRowId.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum ChecklistRowId: string
{
    case Dns = 'dns';
    case MtaSts = 'mta_sts';
    case Dmarc = 'dmarc';
    case Logo = 'logo';
    case Certificate = 'certificate';
    case Postmaster = 'postmaster';
    case Campaigns = 'campaigns';
    case Mailboxes = 'mailboxes';
    case Yahoo = 'yahoo';
    case SenderPhotos = 'sender_photos';
    case OldProvider = 'old_provider';
}
