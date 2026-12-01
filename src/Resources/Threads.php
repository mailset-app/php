<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/**
 * `$mailset->threads`: list(), get(), update(), markAllRead(), count(),
 * updateAll(), search(), label(), assign(), snooze(), unsnooze(), classify().
 */
class Threads extends Resource
{
    /**
     * List conversations.
     *
     * A MAILSET_KEY with the read grant, or a MAILSET_TOKEN.
     *
     * @param array{
     *     mailbox?: string,
     *     place?: 'inbox'|'archived'|'trash'|'junk',
     *     starred?: bool,
     *     important?: bool,
     *     sent?: bool,
     *     label?: string,
     *     snoozed?: bool,
     *     tab?: 'primary'|'updates'|'newsletters'|'promotions',
     *     limit?: int,
     *     before?: string,
     * } $params
     *   - `mailbox`: Only this mailbox. Left out: every mailbox you can
     *     open.
     *   - `place`: Where to look: `inbox`, `archived`, `trash` or `junk`.
     *     Defaults to "inbox".
     *   - `starred`: Only conversations with a starred message.
     *   - `important`: Conversations marked important, anywhere but Trash
     *     and Junk.
     *   - `sent`: The Sent folder: conversations you’ve written in, wherever
     *     they are.
     *   - `label`: Conversations with this label, anywhere but Trash and
     *     Junk.
     *   - `snoozed`: Only what you’ve snoozed.
     *   - `tab`: One tab of the inbox.
     *   - `limit`: How many conversations a page holds, 1 to 100. Defaults
     *     to 50.
     *   - `before`: The `next` of the page before, for the page after it.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/threads#threads.list
     */
    public function list(array $params = [], array $options = []): Types\ThreadPage
    {
        return Types\ThreadPage::fromArray(Wire::object($this->callCommand('threads.list', $params, $options)));
    }

    /**
     * Read a conversation.
     *
     * A MAILSET_KEY with the read grant, or a MAILSET_TOKEN.
     *
     * @param array{id: string} $params
     *   - `id`: The conversation’s id, from `threads list` or `threads
     *     search`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/threads#threads.get
     */
    public function get(array $params, array $options = []): Types\ThreadDetail
    {
        return Types\ThreadDetail::fromArray(Wire::object($this->callCommand('threads.get', $params, $options)));
    }

    /**
     * Mark, star, mark important, archive or move conversations.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{
     *     ids: list<string>,
     *     unread?: bool,
     *     starred?: bool,
     *     important?: bool,
     *     place?: 'inbox'|'archived'|'trash'|'junk',
     * } $params
     *   - `ids`: The conversations’ ids, 1 to 200.
     *   - `unread`: Mark them unread, or read.
     *   - `starred`: Star them, or take the star off.
     *   - `important`: Sets the Important marker by hand, or clears it.
     *   - `place`: Move them: `inbox`, `archived`, `trash` or `junk`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/threads#threads.update
     */
    public function update(array $params, array $options = []): Types\ThreadsUpdateResult
    {
        return Types\ThreadsUpdateResult::fromArray(Wire::object($this->callCommand('threads.update', $params, $options)));
    }

    /**
     * Mark a whole list as read, not only what is loaded.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{
     *     mailbox?: string,
     *     place?: 'inbox'|'archived'|'trash'|'junk',
     *     starred?: bool,
     *     important?: bool,
     *     sent?: bool,
     *     label?: string,
     *     snoozed?: bool,
     *     query?: string,
     *     except?: list<string>,
     *     owner?: 'unassigned'|'mine',
     *     tab?: 'primary'|'updates'|'newsletters'|'promotions',
     * } $params
     *   - `mailbox`: Only this mailbox. Left out: every mailbox you can
     *     open.
     *   - `place`: Where to look: `inbox`, `archived`, `trash` or `junk`.
     *     Defaults to "inbox".
     *   - `starred`: Only conversations with a starred message.
     *   - `important`: Conversations marked important, anywhere but Trash
     *     and Junk.
     *   - `sent`: Conversations you’ve written in, wherever they are.
     *   - `label`: Conversations with this label, anywhere but Trash and
     *     Junk.
     *   - `snoozed`: Only what you’ve snoozed.
     *   - `query`: A search’s results, with the same words as `threads
     *     search`.
     *   - `except`: Mailboxes to leave alone: All inboxes hides these.
     *     Defaults to [].
     *   - `owner`: One tab of a shared mailbox.
     *   - `tab`: One tab of a personal inbox.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/threads#threads.markAllRead
     */
    public function markAllRead(array $params = [], array $options = []): Types\ThreadsMarkAllReadResult
    {
        return Types\ThreadsMarkAllReadResult::fromArray(Wire::object($this->callCommand('threads.markAllRead', $params, $options)));
    }

    /**
     * Count the conversations in a whole list; a search counts up to 1,000.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{
     *     mailbox?: string,
     *     place?: 'inbox'|'archived'|'trash'|'junk',
     *     starred?: bool,
     *     important?: bool,
     *     sent?: bool,
     *     label?: string,
     *     snoozed?: bool,
     *     query?: string,
     *     except?: list<string>,
     *     owner?: 'unassigned'|'mine',
     *     tab?: 'primary'|'updates'|'newsletters'|'promotions',
     * } $params
     *   - `mailbox`: Only this mailbox. Left out: every mailbox you can
     *     open.
     *   - `place`: Where to look: `inbox`, `archived`, `trash` or `junk`.
     *     Defaults to "inbox".
     *   - `starred`: Only conversations with a starred message.
     *   - `important`: Conversations marked important, anywhere but Trash
     *     and Junk.
     *   - `sent`: Conversations you’ve written in, wherever they are.
     *   - `label`: Conversations with this label, anywhere but Trash and
     *     Junk.
     *   - `snoozed`: Only what you’ve snoozed.
     *   - `query`: A search’s results, with the same words as `threads
     *     search`.
     *   - `except`: Mailboxes to leave alone: All inboxes hides these.
     *     Defaults to [].
     *   - `owner`: One tab of a shared mailbox.
     *   - `tab`: One tab of a personal inbox.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/threads#threads.count
     */
    public function count(array $params = [], array $options = []): Types\ThreadsCountResult
    {
        return Types\ThreadsCountResult::fromArray(Wire::object($this->callCommand('threads.count', $params, $options)));
    }

    /**
     * Archive, move, mark, star or label a whole list, not only what is
     * loaded.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{
     *     mailbox?: string,
     *     place?: 'inbox'|'archived'|'trash'|'junk',
     *     starred?: bool,
     *     important?: bool,
     *     sent?: bool,
     *     label?: string,
     *     snoozed?: bool,
     *     query?: string,
     *     except?: list<string>,
     *     owner?: 'unassigned'|'mine',
     *     tab?: 'primary'|'updates'|'newsletters'|'promotions',
     *     change: array{
     *         unread?: bool,
     *         starred?: bool,
     *         important?: bool,
     *         place?: 'inbox'|'archived'|'trash'|'junk',
     *         add?: list<string>,
     *         remove?: list<string>,
     *     },
     *     after?: string,
     * } $params
     *   - `mailbox`: Only this mailbox. Left out: every mailbox you can
     *     open.
     *   - `place`: Where to look: `inbox`, `archived`, `trash` or `junk`.
     *     Defaults to "inbox".
     *   - `starred`: Only conversations with a starred message.
     *   - `important`: Conversations marked important, anywhere but Trash
     *     and Junk.
     *   - `sent`: Conversations you’ve written in, wherever they are.
     *   - `label`: Conversations with this label, anywhere but Trash and
     *     Junk.
     *   - `snoozed`: Only what you’ve snoozed.
     *   - `query`: A search’s results, with the same words as `threads
     *     search`.
     *   - `except`: Mailboxes to leave alone: All inboxes hides these.
     *     Defaults to [].
     *   - `owner`: One tab of a shared mailbox.
     *   - `tab`: One tab of a personal inbox.
     *   - `change`: What happens to each one: the fields of `threads update`
     *     and `threads label`.
     *   - `change.unread`: Mark them unread, or read.
     *   - `change.starred`: Star them, or take the star off.
     *   - `change.important`: Mark them important, or clear it.
     *   - `change.place`: Where they go: Archive, the inbox, Junk or Trash.
     *   - `change.add`: Labels to put on them, by name. Defaults to [].
     *   - `change.remove`: Labels to take off them, by name. Defaults to [].
     *   - `after`: Where the last call stopped: its `next`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/threads#threads.updateAll
     */
    public function updateAll(array $params, array $options = []): Types\ThreadsUpdateAllResult
    {
        return Types\ThreadsUpdateAllResult::fromArray(Wire::object($this->callCommand('threads.updateAll', $params, $options)));
    }

    /**
     * Search mail, with from:, to:, subject:, has:attachment, larger:,
     * smaller:, before:, after:, is:important, brackets, OR, and -word.
     *
     * A MAILSET_KEY with the read grant, or a MAILSET_TOKEN.
     *
     * @param array{
     *     query: string,
     *     limit?: int,
     *     before?: string,
     *     prefix?: bool,
     * } $params
     *   - `query`: What to find: words, and operators such as `from:`,
     *     `to:`, `subject:`, `has:attachment`, `larger:`, `before:`, `after:`,
     *     `is:important`, `OR` and `-word`. Up to 500 characters.
     *   - `limit`: How many conversations a page holds, 1 to 100. Defaults
     *     to 50.
     *   - `before`: The `next` of the page before, for the page after it.
     *   - `prefix`: The last word is still being typed: a bare word of two
     *     letters or more matches the start of a word.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/threads#threads.search
     */
    public function search(array $params, array $options = []): Types\ThreadPage
    {
        return Types\ThreadPage::fromArray(Wire::object($this->callCommand('threads.search', $params, $options)));
    }

    /**
     * Put labels on conversations, or take them off.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{
     *     ids: list<string>,
     *     add?: list<string>,
     *     remove?: list<string>,
     * } $params
     *   - `ids`: The conversations’ ids, 1 to 200.
     *   - `add`: Labels to put on them, by name. Defaults to [].
     *   - `remove`: Labels to take off them, by name. Defaults to [].
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/threads#threads.label
     */
    public function label(array $params, array $options = []): Types\ThreadsLabelResult
    {
        return Types\ThreadsLabelResult::fromArray(Wire::object($this->callCommand('threads.label', $params, $options)));
    }

    /**
     * Give a conversation in a shared mailbox an owner.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{id: string, assignee: string} $params
     *   - `id`: The conversation’s id.
     *   - `assignee`: Someone in the mailbox, or `nobody`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/threads#threads.assign
     */
    public function assign(array $params, array $options = []): Types\ThreadsAssignResult
    {
        return Types\ThreadsAssignResult::fromArray(Wire::object($this->callCommand('threads.assign', $params, $options)));
    }

    /**
     * Hide conversations until a time.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{ids: list<string>, until: int|string} $params
     *   - `ids`: The conversations’ ids, 1 to 200.
     *   - `until`: When they come back: ms since the epoch, or an ISO date
     *     and time with its offset (`2026-12-07T09:00:00Z`).
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/threads#threads.snooze
     */
    public function snooze(array $params, array $options = []): Types\ThreadsSnoozeResult
    {
        return Types\ThreadsSnoozeResult::fromArray(Wire::object($this->callCommand('threads.snooze', $params, $options)));
    }

    /**
     * Bring snoozed conversations back now.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{ids: list<string>} $params
     *   - `ids`: The conversations’ ids, 1 to 200.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/threads#threads.unsnooze
     */
    public function unsnooze(array $params, array $options = []): Types\ThreadsUnsnoozeResult
    {
        return Types\ThreadsUnsnoozeResult::fromArray(Wire::object($this->callCommand('threads.unsnooze', $params, $options)));
    }

    /**
     * Move conversations to a tab, and keep them there.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{
     *     ids: list<string>,
     *     tab: 'primary'|'updates'|'newsletters'|'promotions',
     * } $params
     *   - `ids`: The conversations’ ids, 1 to 200.
     *   - `tab`: The tab they go to.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/threads#threads.classify
     */
    public function classify(array $params, array $options = []): Types\ThreadsClassifyResult
    {
        return Types\ThreadsClassifyResult::fromArray(Wire::object($this->callCommand('threads.classify', $params, $options)));
    }
}
