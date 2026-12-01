<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->settings`: get(), set(). */
class Settings extends Resource
{
    /**
     * Show your settings.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/settings#settings.get
     */
    public function get(array $params = [], array $options = []): Types\Settings
    {
        return Types\Settings::fromArray(Wire::object($this->callCommand('settings.get', $params, $options)));
    }

    /**
     * Change settings.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{
     *     density?: 'comfortable'|'compact',
     *     inboxType?: 'sections'|'tabs'|'unread'|'starred',
     *     inboxTabs?: list<'primary'|'updates'|'newsletters'|'promotions'|'receipts'|'notifications'>,
     *     allInboxesHidden?: list<string>,
     *     readingPane?: 'none'|'right'|'below',
     *     timeFormat?: '24h'|'12h',
     *     undoSeconds?: int,
     *     conversations?: bool,
     *     sendArchive?: bool,
     *     images?: 'ask'|'always',
     *     originalColors?: list<string>,
     *     leaveAsk?: bool,
     *     shortcuts?: bool,
     *     notify?: 'all'|'important'|'people'|'none',
     *     notifyPerMailbox?: array<string, 'same'|'all'|'none'>,
     *     preview?: 'full'|'sender'|'none',
     *     push?: bool,
     *     quiet?: bool,
     *     digest?: 'off'|'daily'|'weekly',
     *     ai?: bool,
     *     triage?: bool,
     *     summaries?: bool,
     *     drafts?: bool,
     *     followUps?: int,
     *     phishing?: bool,
     *     aliasReply?: 'received'|'default',
     *     vacation?: bool,
     *     forwarding?: 'passkey'|'never',
     *     sharedAi?: bool,
     *     sessionDays?: int,
     * } $params
     *   - `density`: How tight lists are: `comfortable` or `compact`.
     *   - `inboxType`: How the inbox is cut up: `sections`, `tabs`, unread
     *     first (`unread`) or starred first (`starred`).
     *   - `inboxTabs`: Which categories are tabs of their own. The rest fold
     *     into Updates. `primary` always stays.
     *   - `allInboxesHidden`: Mailboxes kept out of All inboxes. A new
     *     mailbox is in until you say otherwise.
     *   - `readingPane`: Where an open conversation shows beside the list:
     *     `none`, `right` or `below`.
     *   - `timeFormat`: How times read: 24-hour (18:00) or 12-hour (6:00
     *     PM).
     *   - `undoSeconds`: Seconds mail waits before it leaves, so it can be
     *     taken back: 5, 10, 20 or 30.
     *   - `conversations`: On folds older messages in a conversation. Off
     *     opens them all.
     *   - `sendArchive`: Show a button that sends a reply and archives the
     *     conversation.
     *   - `images`: Remote images in mail: `ask` before showing them, or
     *     `always` show them.
     *   - `originalColors`: Senders whose mail shows in the colours it was
     *     sent in, never recoloured for the dark theme: the message’s Original
     *     colours switch, on the web and the iPhone. The newest go last.
     *   - `leaveAsk`: Ask before Unsubscribe opens a sender’s own page in a
     *     new tab.
     *   - `shortcuts`: Keyboard shortcuts on or off.
     *   - `notify`: Which new mail notifies you: `all`, `important`, only
     *     mail from `people`, or `none`.
     *   - `notifyPerMailbox`: Mailboxes that notify differently, by address:
     *     `same` as `notify`, `all` or `none`.
     *   - `preview`: What a notification shows: the sender and subject
     *     (`full`), only the `sender`, or `none`.
     *   - `push`: Push notifications on or off.
     *   - `quiet`: Quiet hours: notifications from 22:00 to 07:00 are held,
     *     then arrive as one.
     *   - `digest`: A summary of new mail filed in your inbox: `off`,
     *     `daily` or `weekly`.
     *   - `ai`: AI on your mail. Off, none of your mail goes to a model.
     *   - `triage`: Sort mail into tabs and flag what needs a reply. Off,
     *     there’s one inbox.
     *   - `summaries`: A short summary on long conversations.
     *   - `drafts`: Draft replies written for you. Nothing is sent without
     *     you.
     *   - `followUps`: Days without an answer before mail you sent comes
     *     back: 2, 3, 5 or 7. 0 turns it off.
     *   - `phishing`: Warn about mail that looks forged.
     *   - `aliasReply`: The address a reply goes from: the one the mail
     *     reached (`received`), or your `default` address.
     *   - `vacation`: Whether your vacation replies may go out.
     *   - `forwarding`: Forwarding rules: allowed with a `passkey` check, or
     *     `never`.
     *   - `sharedAi`: Whether AI runs on shared mailboxes.
     *   - `sessionDays`: How long a new sign-in lasts, in days: 30, 7 or 0.5
     *     (12 hours).
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/settings#settings.set
     */
    public function set(array $params = [], array $options = []): Types\Settings
    {
        return Types\Settings::fromArray(Wire::object($this->callCommand('settings.set', $params, $options)));
    }
}
