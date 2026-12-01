<?php

declare(strict_types=1);

namespace Mailset\Concerns;

use Mailset\Internal\Compose;
use Mailset\Internal\Transport;
use Mailset\MailsetException;
use Mailset\Types\CampaignSubmitted;

/**
 * `$mailset->campaigns->submit()`, written by hand (`campaigns.submit`):
 * each message is built from its fields here, never asked of the caller as
 * base64.
 */
trait SubmitsCampaigns
{
    /**
     * Sends a campaign's messages, one per recipient, from a sending domain.
     * Any number: past 100 they go in several calls. Answers one result per
     * message, in order: `CampaignResultQueued`, or `CampaignResultRefused`
     * with why. It needs a campaigns key (`mailset keys create --campaigns`).
     *
     * @param string $domain The sending domain the messages go from.
     * @param list<array{
     *     campaign: string,
     *     recipient: string,
     *     track?: array{opens: bool, clicks: bool},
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
     * }> $messages
     *   Each message: its fields, as `send` takes them (`from` an address at
     *   the sending domain), or `raw`, a whole message you built yourself, as
     *   text. With them:
     *   - `campaign`: your own id for the campaign: 1 to 64 letters, digits, - or _.
     *   - `recipient`: your own id for the recipient, in the same form.
     *   - `track`: what to track, `opens` and `clicks`. Only a domain with a
     *     tracking domain can. Nothing unless told.
     *   Both ids come back on every event.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     * @throws MailsetException When a message can't be built, the key is refused, or Mailset can't be reached.
     * @see https://mailset.app/docs/api/campaigns#campaigns.submit
     */
    public function submit(string $domain, array $messages, array $options = []): CampaignSubmitted
    {
        $now = $this->transport->now();
        $built = [];
        foreach ($messages as $message) {
            if (!is_array($message)) {
                throw Compose::refused('Each message of a campaign is an array of its fields.');
            }
            $campaign = $message['campaign'] ?? null;
            $recipient = $message['recipient'] ?? null;
            if (!is_string($campaign) || !is_string($recipient)) {
                throw Compose::refused('Each message of a campaign needs its campaign and recipient.');
            }
            $track = $message['track'] ?? null;
            unset($message['campaign'], $message['recipient'], $message['track']);
            $built[] = [
                'raw' => self::rawOf($message, $now),
                'campaign' => $campaign,
                'recipient' => $recipient,
                'track' => [
                    'opens' => is_array($track) && ($track['opens'] ?? false) === true,
                    'clicks' => is_array($track) && ($track['clicks'] ?? false) === true,
                ],
            ];
        }
        $results = [];
        foreach (array_chunk($built, Compose::MAX_SUBMIT_MESSAGES) as $chunk) {
            $answer = $this->callCommand('campaigns.submit', ['domain' => $domain, 'messages' => $chunk], $options);
            if (!is_array($answer) || !is_array($answer['results'] ?? null)) {
                throw Transport::unreachable(command: 'campaigns.submit');
            }
            array_push($results, ...array_values($answer['results']));
        }

        return CampaignSubmitted::fromArray(['results' => $results]);
    }

    /**
     * A message as a sending domain takes it: base64 of the whole message,
     * built from its fields, or the `raw` one given.
     *
     * @param array<array-key, mixed> $message
     */
    private static function rawOf(array $message, int $now): string
    {
        if (array_key_exists('raw', $message)) {
            if (!is_string($message['raw']) || count($message) > 1) {
                throw Compose::refused('A raw message is the whole message, as text, with nothing beside it.');
            }

            return base64_encode($message['raw']);
        }

        return base64_encode(Compose::message($message, $now, Compose::MESSAGE_FIELDS)['raw']);
    }
}
