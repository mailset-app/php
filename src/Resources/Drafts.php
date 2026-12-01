<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->drafts`: save(), list(), remove(), attach(), detach(), forward(). */
class Drafts extends Resource
{
    /**
     * Save a draft, new or by id.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{
     *     id?: string,
     *     from: string,
     *     to?: string,
     *     cc?: string,
     *     bcc?: string,
     *     subject?: string,
     *     text?: string,
     *     threadId?: string,
     *     markdown?: bool,
     * } $params
     *   - `id`: The draft to change. Left out: a new draft.
     *   - `from`: One of your addresses.
     *   - `to`: Who it goes to, as typed: addresses with commas between
     *     them. Defaults to "".
     *   - `cc`: Who gets a copy, as typed. Defaults to "".
     *   - `bcc`: Who gets a hidden copy, as typed. Defaults to "".
     *   - `subject`: The subject, on one line. Defaults to "".
     *   - `text`: The draft’s text. Defaults to "".
     *   - `threadId`: The conversation it answers.
     *   - `markdown`: `text` has Markdown to send as formatting. Defaults to
     *     false.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/drafts#drafts.save
     */
    public function save(array $params, array $options = []): Types\Draft
    {
        return Types\Draft::fromArray(Wire::object($this->callCommand('drafts.save', $params, $options)));
    }

    /**
     * List your drafts.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\Draft>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/drafts#drafts.list
     */
    public function list(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('drafts.list', $params, $options), static fn (mixed $value) => Types\Draft::fromArray(Wire::object($value)));
    }

    /**
     * Throw a draft away.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{id: string} $params
     *   - `id`: The draft’s id.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/drafts#drafts.remove
     */
    public function remove(array $params, array $options = []): Types\DraftsRemoveResult
    {
        return Types\DraftsRemoveResult::fromArray(Wire::object($this->callCommand('drafts.remove', $params, $options)));
    }

    /**
     * Attach a file to a draft.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{
     *     id: string,
     *     name: string,
     *     contentType?: string,
     *     data: string,
     * } $params
     *   - `id`: The draft’s id.
     *   - `name`: The file’s name.
     *   - `contentType`: Its media type. Defaults to
     *     "application/octet-stream".
     *   - `data`: The file, base64.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/drafts#drafts.attach
     */
    public function attach(array $params, array $options = []): Types\DraftFile
    {
        return Types\DraftFile::fromArray(Wire::object($this->callCommand('drafts.attach', $params, $options)));
    }

    /**
     * Take a file off a draft.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{file: string} $params
     *   - `file`: The attached file’s id, from the draft’s `files`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/drafts#drafts.detach
     */
    public function detach(array $params, array $options = []): Types\DraftsDetachResult
    {
        return Types\DraftsDetachResult::fromArray(Wire::object($this->callCommand('drafts.detach', $params, $options)));
    }

    /**
     * Copy a message’s attachments onto a draft.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{id: string, messageId: string} $params
     *   - `id`: The draft’s id.
     *   - `messageId`: The message whose attachments are copied.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/drafts#drafts.forward
     */
    public function forward(array $params, array $options = []): Types\DraftsForwardResult
    {
        return Types\DraftsForwardResult::fromArray(Wire::object($this->callCommand('drafts.forward', $params, $options)));
    }
}
