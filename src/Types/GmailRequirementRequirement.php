<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The values of GmailRequirementRequirement.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum GmailRequirementRequirement: string
{
    case Spf = 'SPF';
    case Dkim = 'DKIM';
    case SpfAndDkim = 'SPF_AND_DKIM';
    case DmarcPolicy = 'DMARC_POLICY';
    case DmarcAlignment = 'DMARC_ALIGNMENT';
    case MessageFormatting = 'MESSAGE_FORMATTING';
    case DnsRecords = 'DNS_RECORDS';
    case Encryption = 'ENCRYPTION';
    case UserReportedSpamRate = 'USER_REPORTED_SPAM_RATE';
    case OneClickUnsubscribe = 'ONE_CLICK_UNSUBSCRIBE';
    case HonorUnsubscribe = 'HONOR_UNSUBSCRIBE';
}
