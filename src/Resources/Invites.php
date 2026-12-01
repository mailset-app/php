<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->invites`: list(), revoke(), resend(), extend(). */
class Invites extends Resource
{
    /**
     * List invites nobody has accepted yet.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\InviteRow>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/invites#invites.list
     */
    public function list(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('invites.list', $params, $options), static fn (mixed $value) => Types\InviteRow::fromArray(Wire::object($value)));
    }

    /**
     * Cancel an invite.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{id: string} $params
     *   - `id`: The invite’s id, from `invites list`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/invites#invites.revoke
     */
    public function revoke(array $params, array $options = []): Types\InvitesRevokeResult
    {
        return Types\InvitesRevokeResult::fromArray(Wire::object($this->callCommand('invites.revoke', $params, $options)));
    }

    /**
     * Email an invite again with a new link, and cancel the old one.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. May need a
     * passkey approval.
     *
     * @param array{id: string, note?: string, noEmail?: bool} $params
     *   - `id`: The invite’s id, from `invites list`.
     *   - `note`: One line of your own words for the invite email, up to 500
     *     characters.
     *   - `noEmail`: Only make the new link: nothing is emailed. Defaults to
     *     false.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/invites#invites.resend
     */
    public function resend(array $params, array $options = []): Types\InvitesResendResult
    {
        return Types\InvitesResendResult::fromArray(Wire::object($this->callCommand('invites.resend', $params, $options)));
    }

    /**
     * Keep an invite’s link working for longer, the same link.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. May need a
     * passkey approval.
     *
     * @param array{id: string, days: int} $params
     *   - `id`: The invite’s id, from `invites list`.
     *   - `days`: How many days the link works from now, 1 to 90.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/invites#invites.extend
     */
    public function extend(array $params, array $options = []): Types\InvitesExtendResult
    {
        return Types\InvitesExtendResult::fromArray(Wire::object($this->callCommand('invites.extend', $params, $options)));
    }
}
