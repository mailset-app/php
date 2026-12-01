<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * What the action is about: a `domain`, a `mailbox`, a `member` and so on.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum StepUpPurposeKind: string
{
    case Device = 'device';
    case Member = 'member';
    case Passkey = 'passkey';
    case Domain = 'domain';
    case Mailbox = 'mailbox';
    case Token = 'token';
    case Approval = 'approval';
    case Rule = 'rule';
    case Forward = 'forward';
    case Message = 'message';
    case Group = 'group';
    case Policy = 'policy';
    case Export = 'export';
    case Account = 'account';
    case Recovery = 'recovery';
    case Paperkey = 'paperkey';
    case Dns = 'dns';
    case Google = 'google';
    case Ai = 'ai';
}
