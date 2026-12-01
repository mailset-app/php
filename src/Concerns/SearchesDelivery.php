<?php

declare(strict_types=1);

namespace Mailset\Concerns;

use Mailset\DeliveryClient;
use Mailset\DeliveryLine;
use Mailset\DeliveryPage;
use Mailset\Internal\Compose;
use Mailset\Internal\Transport;
use Mailset\MailsetException;

/**
 * `$mailset->delivery->search()`, written by hand (`delivery.search`): it
 * takes times as PHP has them and answers the lines and the next cursor.
 */
trait SearchesDelivery
{
    /**
     * Finds what became of the mail this key sent, one line per recipient,
     * newest first. A key sees only what left the mailbox it sends as, or for
     * a domain key the addresses it sends as, so a search by `recipient`
     * answers "did Ana get her receipt?" and nothing about anyone else's mail. For each change as it happens, use the hook
     * instead: see `Mailset\Webhooks`.
     *
     * Needs a key that can send (or a MAILSET_TOKEN, role admin or above).
     *
     * @param array{
     *     id?: string,
     *     messageId?: string,
     *     recipient?: string,
     *     sender?: string,
     *     status?: 'sent'|'delivered'|'delayed'|'bounced'|'complained'|'rejected'|'expired'|'skipped',
     *     since?: \DateTimeInterface|int|string,
     *     until?: \DateTimeInterface|int|string,
     *     limit?: int,
     *     cursor?: string,
     * } $params
     *   Every field narrows the search; with none, you get the newest lines.
     *   - `id`: only the lines of one send: the `id` its receipt answered.
     *   - `messageId`: only the lines of the message with this Message-ID, the
     *     `messageId` its receipt answered, with or without the angle brackets.
     *   - `recipient`: a recipient's whole address, or part of one, such as `@example.org`.
     *   - `sender`: one of the addresses this key sends as, or part of one.
     *   - `status`: only lines with this status.
     *   - `since`: from this moment on: a `DateTimeInterface`, ms since the
     *     epoch, or a day as `'2026-11-30'`, which counts from its start in UTC.
     *   - `until`: up to this moment, written like `since`. A day counts to its end.
     *   - `limit`: how many lines a page holds, 1 to 200. 50 unless told.
     *   - `cursor`: the `next` of the page before, for the page after it.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     * @throws MailsetException When the key is refused, or Mailset can't be reached.
     * @see https://mailset.app/docs/api/delivery#delivery.search
     */
    public function search(array $params = [], array $options = []): DeliveryPage
    {
        Compose::only($params, ['id', 'messageId', 'recipient', 'sender', 'status', 'since', 'until', 'limit', 'cursor']);
        $search = [];
        foreach ($params as $name => $value) {
            if ($value === null) {
                continue;
            }
            $search[$name] = $value instanceof \DateTimeInterface ? (int) $value->format('Uv') : $value;
        }
        $data = $this->callCommand('delivery.search', $search, $options);
        if (!is_array($data) || !is_array($data['events'] ?? null)) {
            throw Transport::unreachable(command: 'delivery.search');
        }
        $lines = [];
        foreach ($data['events'] as $line) {
            if (
                !is_array($line)
                || !is_string($line['id'] ?? null)
                || !(is_int($line['at'] ?? null) || is_float($line['at'] ?? null))
                || !is_string($line['recipient'] ?? null)
                || !is_string($line['status'] ?? null)
            ) {
                throw Transport::unreachable(command: 'delivery.search');
            }
            $lines[] = new DeliveryLine(
                $line['id'],
                (int) $line['at'],
                is_string($line['sender'] ?? null) ? $line['sender'] : null,
                $line['recipient'],
                // A status this version doesn't know still shows, as Mailset names it.
                $line['status'],
                is_string($line['reason'] ?? null) ? $line['reason'] : null,
                is_string($line['message'] ?? null) ? $line['message'] : null,
                is_string($line['messageId'] ?? null) ? $line['messageId'] : null,
                self::clientOf($line['client'] ?? null),
            );
        }

        return new DeliveryPage($lines, is_string($data['next'] ?? null) ? $data['next'] : null);
    }

    /** A line's client, or null for none (a server older than the field sends none), or for one that doesn't read. */
    private static function clientOf(mixed $client): ?DeliveryClient
    {
        if (!is_array($client) || !is_string($client['name'] ?? null)) {
            return null;
        }

        // A name this version doesn't know still shows, as Mailset names it.
        return new DeliveryClient($client['name'], is_string($client['version'] ?? null) ? $client['version'] : null);
    }
}
