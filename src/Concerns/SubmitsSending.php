<?php

declare(strict_types=1);

namespace Mailset\Concerns;

use Mailset\Internal\Compose;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types\SendingSubmitted;

/**
 * `$mailset->sending->submit()`, written by hand (`sending.submit`): the
 * message is built from its fields here, never asked of the caller as
 * base64.
 */
trait SubmitsSending
{
    /**
     * Sends one message from a sending domain, the way a reply goes, never
     * tracked. Answers each envelope address: `SendingResultQueued`, or
     * `SendingResultRefused` with why.
     *
     * @param string $domain The sending domain the message goes from.
     * @param string $ref Your own id for the message: 1 to 64 letters, digits, - or _. It comes back on its events.
     * @param array{
     *     raw?: string,
     *     from?: string|array{name?: string|null, email: string},
     *     to?: string|array{name?: string|null, email: string}|list<string|array{name?: string|null, email: string}>,
     *     cc?: string|array{name?: string|null, email: string}|list<string|array{name?: string|null, email: string}>,
     *     bcc?: string|array{name?: string|null, email: string}|list<string|array{name?: string|null, email: string}>,
     *     replyTo?: string|array{name?: string|null, email: string}|list<string|array{name?: string|null, email: string}>,
     *     subject?: string,
     *     text?: string,
     *     html?: string,
     *     attachments?: list<array{filename: string, contentType?: string, content?: string, base64?: string}>,
     *     headers?: array<string, string>,
     * } $message
     *   Its fields, as `send` takes them (`from` an address at the sending
     *   domain), or `raw`, a whole message you built yourself, as text.
     * @param list<string>|null $recipients Who it goes to. Left out, everyone it names in To, Cc and Bcc.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     * @throws MailsetException When the message can't be built, the key is refused, or Mailset can't be reached.
     * @see https://mailset.app/docs/api/sending#sending.submit
     */
    public function submit(string $domain, string $ref, array $message, ?array $recipients = null, array $options = []): SendingSubmitted
    {
        if (array_key_exists('raw', $message)) {
            if (!is_string($message['raw']) || count($message) > 1) {
                throw Compose::refused('A raw message is the whole message, as text, with nothing beside it.');
            }
            $raw = $message['raw'];
        } else {
            $raw = Compose::message($message, $this->transport->now(), Compose::MESSAGE_FIELDS)['raw'];
        }
        $input = ['domain' => $domain, 'ref' => $ref, 'raw' => base64_encode($raw)];
        if ($recipients !== null) {
            $input['recipients'] = array_values($recipients);
        }

        return SendingSubmitted::fromArray(Wire::object($this->callCommand('sending.submit', $input, $options)));
    }
}
