<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->blocks`: list(), add(), addMany(), remove(). */
class Blocks extends Resource
{
    /**
     * List the senders blocked in your mailboxes.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\Block>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/blocks#blocks.list
     */
    public function list(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('blocks.list', $params, $options), static fn (mixed $value) => Types\Block::fromArray(Wire::object($value)));
    }

    /**
     * Discard a sender’s new mail in one mailbox.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{mailbox: string, address: string, everywhere?: bool} $params
     *   - `mailbox`: One of your mailboxes, by address.
     *   - `address`: The sender’s address.
     *   - `everywhere`: In every mailbox you can open, not only this one.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\Block>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/blocks#blocks.add
     */
    public function add(array $params, array $options = []): array
    {
        return Wire::list($this->callCommand('blocks.add', $params, $options), static fn (mixed $value) => Types\Block::fromArray(Wire::object($value)));
    }

    /**
     * Block several senders at once, each in its own mailbox.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{senders: list<array{mailbox: string, address: string}>} $params
     *   - `senders`: The senders to block, each with the mailbox to block it
     *     in. Up to 100.
     *   - `senders[].mailbox`: One of your mailboxes, by address.
     *   - `senders[].address`: The sender’s address.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\Block>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/blocks#blocks.addMany
     */
    public function addMany(array $params, array $options = []): array
    {
        return Wire::list($this->callCommand('blocks.addMany', $params, $options), static fn (mixed $value) => Types\Block::fromArray(Wire::object($value)));
    }

    /**
     * Stop blocking a sender.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{mailbox: string, address: string, everywhere?: bool} $params
     *   - `mailbox`: One of your mailboxes, by address.
     *   - `address`: The sender’s address.
     *   - `everywhere`: In every mailbox you can open, not only this one.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/blocks#blocks.remove
     */
    public function remove(array $params, array $options = []): Types\BlocksRemoveResult
    {
        return Types\BlocksRemoveResult::fromArray(Wire::object($this->callCommand('blocks.remove', $params, $options)));
    }
}
