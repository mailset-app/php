<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * The values of AiJob.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum AiJob: string
{
    case Triage = 'triage';
    case Phishing = 'phishing';
    case Summary = 'summary';
    case Replies = 'replies';
    case Draft = 'draft';
    case Followup = 'followup';
    case Search = 'search';
    case Chat = 'chat';
}
