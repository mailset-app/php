<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/**
 * `$mailset->messages`: send(), markUnread(), original(), star(), delete(),
 * report(), unsubscribe(), submit(), submitMany(), cancel(), sendNow(),
 * scheduled().
 */
class Messages extends Resource
{
    /**
     * Send mail from one of your addresses. A reply (threadId) carries the
     * message it answers under your text, as Gmail quotes it; quote false
     * sends it bare.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{
     *     from: string,
     *     to?: list<string>,
     *     cc?: list<string>,
     *     bcc?: list<string>,
     *     subject?: string,
     *     text: string,
     *     threadId?: string,
     *     delaySeconds?: int,
     *     sendAt?: int,
     *     draftId?: string,
     *     markdown?: bool,
     *     quote?: bool,
     *     answering?: string,
     * } $params
     *   - `from`: One of your addresses.
     *   - `to`: Who it goes to, up to 100 addresses. Defaults to [].
     *   - `cc`: Who gets a copy, up to 100 addresses. Defaults to [].
     *   - `bcc`: Who gets a copy the others don’t see, up to 100 addresses.
     *     Defaults to [].
     *   - `subject`: The subject, on one line. Defaults to "".
     *   - `text`: The message’s text.
     *   - `threadId`: Answering this conversation.
     *   - `delaySeconds`: Seconds to hold it so it can be taken back, 0 to
     *     120. Defaults to 0.
     *   - `sendAt`: Scheduled send: when, in ms since the epoch.
     *   - `draftId`: The draft this came from. It goes once the mail has.
     *   - `markdown`: `text` has **bold**, *italic*, lists, quotes or links
     *     to send as formatting. Defaults to false.
     *   - `quote`: A reply carries the message it answers under the new
     *     text, added here at send time. False sends the new text alone.
     *     Defaults to true.
     *   - `answering`: The conversation’s message this answers, for that
     *     quote: the newest that arrived unless given.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/messages#messages.send
     */
    public function send(array $params, array $options = []): Types\SendReceipt
    {
        return Types\SendReceipt::fromArray(Wire::object($this->callCommand('messages.send', $params, $options)));
    }

    /**
     * Mark a conversation unread from this message on.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{id: string} $params
     *   - `id`: The message’s id, from `threads get`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/messages#messages.markUnread
     */
    public function markUnread(array $params, array $options = []): Types\MessagesMarkUnreadResult
    {
        return Types\MessagesMarkUnreadResult::fromArray(Wire::object($this->callCommand('messages.markUnread', $params, $options)));
    }

    /**
     * Get a message as it arrived, as an .eml file.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{id: string} $params
     *   - `id`: The message’s id, from `threads get`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/messages#messages.original
     */
    public function original(array $params, array $options = []): Types\MessagesOriginalResult
    {
        return Types\MessagesOriginalResult::fromArray(Wire::object($this->callCommand('messages.original', $params, $options)));
    }

    /**
     * Star one message, or take its star off.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{id: string, starred?: bool} $params
     *   - `id`: The message’s id, from `threads get`.
     *   - `starred`: True to star it, false to take the star off. Defaults
     *     to true.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/messages#messages.star
     */
    public function star(array $params, array $options = []): Types\MessagesStarResult
    {
        return Types\MessagesStarResult::fromArray(Wire::object($this->callCommand('messages.star', $params, $options)));
    }

    /**
     * Delete one message for good, with its files.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. May need a
     * passkey approval.
     *
     * @param array{id: string} $params
     *   - `id`: The message’s id, from `threads get`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/messages#messages.delete
     */
    public function delete(array $params, array $options = []): Types\MessagesDeleteResult
    {
        return Types\MessagesDeleteResult::fromArray(Wire::object($this->callCommand('messages.delete', $params, $options)));
    }

    /**
     * Report one message as junk or phishing, and move it to Junk.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{id: string, kind?: 'junk'|'phishing'} $params
     *   - `id`: The message’s id, from `threads get`.
     *   - `kind`: `junk` or `phishing`. Defaults to "junk".
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/messages#messages.report
     */
    public function report(array $params, array $options = []): Types\MessagesReportResult
    {
        return Types\MessagesReportResult::fromArray(Wire::object($this->callCommand('messages.report', $params, $options)));
    }

    /**
     * Unsubscribe from whoever sent a message: asked for you, or their page to
     * open.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{id: string} $params
     *   - `id`: The message’s id, from `threads get`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/messages#messages.unsubscribe
     */
    public function unsubscribe(array $params, array $options = []): Types\UnsubscribeResult
    {
        return Types\UnsubscribeResult::fromArray(Wire::object($this->callCommand('messages.unsubscribe', $params, $options)));
    }

    /**
     * Send a whole RFC 5322 message as written.
     *
     * A MAILSET_KEY with the send grant, or a MAILSET_TOKEN.
     *
     * @param array{
     *     data: string,
     *     transactional?: bool,
     *     mode?: 'transactional'|'promotional',
     *     deliverBy?: int,
     * } $params
     *   - `data`: The whole RFC 5322 message, in base64, up to 20 MB.
     *   - `transactional`: A product’s own mail: no copy in Sent, nobody
     *     added to contacts, and only the delivery log remembers it. Defaults
     *     to false.
     *   - `mode`: The kind of product mail. `transactional`: a code or a
     *     receipt, which can’t carry List-Unsubscribe or Precedence: bulk.
     *     `promotional`: a newsletter or an offer, to one address in To; with
     *     no List-Unsubscribe of its own, Mailset adds a one-click one and
     *     puts the link at `{{mailset_unsubscribe}}` in the body, or on a last
     *     line.
     *   - `deliverBy`: The latest it may go out, in milliseconds since 1970.
     *     Held past it at submit, it is refused with `retryAt`; still waiting
     *     when it comes, it is dropped unsent.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/messages#messages.submit
     */
    public function submit(array $params, array $options = []): Types\Receipt
    {
        return Types\Receipt::fromArray(Wire::object($this->callCommand('messages.submit', $params, $options)));
    }

    /**
     * Send up to 100 whole messages, each with its own answer.
     *
     * A MAILSET_KEY with the send grant, or a MAILSET_TOKEN.
     *
     * @param array{
     *     messages: list<array{
     *         data: string,
     *         transactional?: bool,
     *         mode?: 'transactional'|'promotional',
     *         deliverBy?: int,
     *     }>,
     * } $params
     *   - `messages`: The messages, 1 to 100, each as `messages submit`
     *     takes one. 48 MB together, before base64.
     *   - `messages[].data`: The whole RFC 5322 message, in base64, up to 20
     *     MB.
     *   - `messages[].transactional`: A product’s own mail: no copy in Sent,
     *     nobody added to contacts, and only the delivery log remembers it.
     *     Defaults to false.
     *   - `messages[].mode`: The kind of product mail. `transactional`: a
     *     code or a receipt, which can’t carry List-Unsubscribe or Precedence:
     *     bulk. `promotional`: a newsletter or an offer, to one address in To;
     *     with no List-Unsubscribe of its own, Mailset adds a one-click one
     *     and puts the link at `{{mailset_unsubscribe}}` in the body, or on a
     *     last line.
     *   - `messages[].deliverBy`: The latest it may go out, in milliseconds
     *     since 1970. Held past it at submit, it is refused with `retryAt`;
     *     still waiting when it comes, it is dropped unsent.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/messages#messages.submitMany
     */
    public function submitMany(array $params, array $options = []): Types\SubmitManyReceipt
    {
        return Types\SubmitManyReceipt::fromArray(Wire::object($this->callCommand('messages.submitMany', $params, $options)));
    }

    /**
     * Take back a message that hasn’t gone yet.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{id: string} $params
     *   - `id`: The waiting message’s id, from `messages send` or `messages
     *     scheduled`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/messages#messages.cancel
     */
    public function cancel(array $params, array $options = []): Types\MessagesCancelResult
    {
        return Types\MessagesCancelResult::fromArray(Wire::object($this->callCommand('messages.cancel', $params, $options)));
    }

    /**
     * Send a message held for Undo now, without waiting out its time.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{id: string} $params
     *   - `id`: The waiting message’s id, from `messages send`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/messages#messages.sendNow
     */
    public function sendNow(array $params, array $options = []): Types\Receipt
    {
        return Types\Receipt::fromArray(Wire::object($this->callCommand('messages.sendNow', $params, $options)));
    }

    /**
     * List mail waiting for its time.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\Scheduled>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/messages#messages.scheduled
     */
    public function scheduled(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('messages.scheduled', $params, $options), static fn (mixed $value) => Types\Scheduled::fromArray(Wire::object($value)));
    }
}
