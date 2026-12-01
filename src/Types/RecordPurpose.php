<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The values of RecordPurpose.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum RecordPurpose: string
{
    case Mx = 'mx';
    case Dkim = 'dkim';
    case Dkim2 = 'dkim2';
    case Dkim3 = 'dkim3';
    case Bounce = 'bounce';
    case BounceSpf = 'bounce_spf';
    case Spf = 'spf';
    case Dmarc = 'dmarc';
    case MtaSts = 'mta_sts';
    case MtaStsHost = 'mta_sts_host';
    case TlsRpt = 'tls_rpt';
    case Bimi = 'bimi';
}
