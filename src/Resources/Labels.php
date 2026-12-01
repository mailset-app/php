<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/** `$mailset->labels`: list(), create(), update(), remove(). */
class Labels extends Resource
{
    /**
     * List your labels.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\Label>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/labels#labels.list
     */
    public function list(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('labels.list', $params, $options), static fn (mixed $value) => Types\Label::fromArray(Wire::object($value)));
    }

    /**
     * Create a label.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{
     *     name: string,
     *     color?: 'slate'|'amber'|'green'|'red'|'blue'|'violet',
     * } $params
     *   - `name`: The label’s name, up to 60 characters.
     *   - `color`: Its colour. Defaults to "slate".
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/labels#labels.create
     */
    public function create(array $params, array $options = []): Types\Label
    {
        return Types\Label::fromArray(Wire::object($this->callCommand('labels.create', $params, $options)));
    }

    /**
     * Rename or recolour a label.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{
     *     name: string,
     *     rename?: string,
     *     color?: 'slate'|'amber'|'green'|'red'|'blue'|'violet',
     * } $params
     *   - `name`: The label’s name as it is now.
     *   - `rename`: Its new name.
     *   - `color`: Its new colour.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/labels#labels.update
     */
    public function update(array $params, array $options = []): Types\Label
    {
        return Types\Label::fromArray(Wire::object($this->callCommand('labels.update', $params, $options)));
    }

    /**
     * Delete a label, and take it off every conversation.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{name: string} $params
     *   - `name`: The label’s name.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/labels#labels.remove
     */
    public function remove(array $params, array $options = []): Types\LabelsRemoveResult
    {
        return Types\LabelsRemoveResult::fromArray(Wire::object($this->callCommand('labels.remove', $params, $options)));
    }
}
