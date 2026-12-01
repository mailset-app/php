<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/**
 * `$mailset->rules`: list(), add(), update(), remove(), reorder(), test(),
 * apply(), import().
 */
class Rules extends Resource
{
    /**
     * List the rules on your mailboxes, in the order they run.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{mailbox?: string} $params
     *   - `mailbox`: Only this mailbox’s rules.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\Rule>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/rules#rules.list
     */
    public function list(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('rules.list', $params, $options), static fn (mixed $value) => Types\Rule::fromArray(Wire::object($value)));
    }

    /**
     * Add a rule.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. May need a
     * passkey approval.
     *
     * @param array{
     *     mailbox: string,
     *     name?: string,
     *     from?: string,
     *     to?: string,
     *     subject?: string,
     *     hasWords?: string,
     *     doesntHave?: string,
     *     hasAttachment?: bool,
     *     larger?: int|string,
     *     smaller?: int|string,
     *     skipInbox?: bool,
     *     markRead?: bool,
     *     star?: bool,
     *     label?: string,
     *     forward?: string,
     *     delete?: bool,
     *     neverJunk?: bool,
     *     important?: bool,
     *     neverImportant?: bool,
     *     tab?: string,
     *     applyExisting?: bool,
     * } $params
     *   - `mailbox`: The mailbox the rule runs on.
     *   - `name`: A name for the rule, up to 120 characters.
     *   - `from`: Mail from this sender: an address, a domain or a name.
     *   - `to`: Mail sent to this address.
     *   - `subject`: Mail with these words in its subject.
     *   - `hasWords`: Mail with these words anywhere in it.
     *   - `doesntHave`: Mail without these words.
     *   - `hasAttachment`: Mail that carries a file.
     *   - `larger`: Mail larger than this: bytes, or `5M`, `500K`.
     *   - `smaller`: Mail smaller than this: bytes, or `5M`, `500K`.
     *   - `skipInbox`: Archive it as it arrives.
     *   - `markRead`: Mark it read.
     *   - `star`: Star it.
     *   - `label`: Put this label on it, by name.
     *   - `forward`: Forward it to this address. Asks for a passkey.
     *   - `delete`: Move it to Trash.
     *   - `neverJunk`: Never send it to Junk.
     *   - `important`: Mark it important.
     *   - `neverImportant`: Never mark it important. Beats `important`.
     *   - `tab`: File it in this inbox tab.
     *   - `applyExisting`: Also run it over the conversations already here.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/rules#rules.add
     */
    public function add(array $params, array $options = []): Types\Rule
    {
        return Types\Rule::fromArray(Wire::object($this->callCommand('rules.add', $params, $options)));
    }

    /**
     * Change a rule.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. May need a
     * passkey approval.
     *
     * @param array{
     *     id: string,
     *     name?: string,
     *     from?: string,
     *     to?: string,
     *     subject?: string,
     *     hasWords?: string,
     *     doesntHave?: string,
     *     hasAttachment?: bool,
     *     larger?: int|string,
     *     smaller?: int|string,
     *     skipInbox?: bool,
     *     markRead?: bool,
     *     star?: bool,
     *     label?: string,
     *     forward?: string,
     *     delete?: bool,
     *     neverJunk?: bool,
     *     important?: bool,
     *     neverImportant?: bool,
     *     tab?: string,
     *     applyExisting?: bool,
     * } $params
     *   - `id`: The rule’s id, from `rules list`.
     *   - `name`: A name for the rule, up to 120 characters.
     *   - `from`: Mail from this sender: an address, a domain or a name.
     *   - `to`: Mail sent to this address.
     *   - `subject`: Mail with these words in its subject.
     *   - `hasWords`: Mail with these words anywhere in it.
     *   - `doesntHave`: Mail without these words.
     *   - `hasAttachment`: Mail that carries a file.
     *   - `larger`: Mail larger than this: bytes, or `5M`, `500K`.
     *   - `smaller`: Mail smaller than this: bytes, or `5M`, `500K`.
     *   - `skipInbox`: Archive it as it arrives.
     *   - `markRead`: Mark it read.
     *   - `star`: Star it.
     *   - `label`: Put this label on it, by name.
     *   - `forward`: Forward it to this address. Asks for a passkey.
     *   - `delete`: Move it to Trash.
     *   - `neverJunk`: Never send it to Junk.
     *   - `important`: Mark it important.
     *   - `neverImportant`: Never mark it important. Beats `important`.
     *   - `tab`: File it in this inbox tab.
     *   - `applyExisting`: Also run it over the conversations already here.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/rules#rules.update
     */
    public function update(array $params, array $options = []): Types\Rule
    {
        return Types\Rule::fromArray(Wire::object($this->callCommand('rules.update', $params, $options)));
    }

    /**
     * Delete a rule.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{id: string} $params
     *   - `id`: The rule’s id, from `rules list`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/rules#rules.remove
     */
    public function remove(array $params, array $options = []): Types\RulesRemoveResult
    {
        return Types\RulesRemoveResult::fromArray(Wire::object($this->callCommand('rules.remove', $params, $options)));
    }

    /**
     * Set the order a mailbox’s rules run in.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{mailbox: string, ids: list<string>} $params
     *   - `mailbox`: The mailbox whose rules these are.
     *   - `ids`: Every rule’s id, in the order they should run.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\Rule>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/rules#rules.reorder
     */
    public function reorder(array $params, array $options = []): array
    {
        return Wire::list($this->callCommand('rules.reorder', $params, $options), static fn (mixed $value) => Types\Rule::fromArray(Wire::object($value)));
    }

    /**
     * Show what a rule would match, without doing anything.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{
     *     id?: string,
     *     mailbox?: string,
     *     name?: string,
     *     from?: string,
     *     to?: string,
     *     subject?: string,
     *     hasWords?: string,
     *     doesntHave?: string,
     *     hasAttachment?: bool,
     *     larger?: int|string,
     *     smaller?: int|string,
     *     skipInbox?: bool,
     *     markRead?: bool,
     *     star?: bool,
     *     label?: string,
     *     forward?: string,
     *     delete?: bool,
     *     neverJunk?: bool,
     *     important?: bool,
     *     neverImportant?: bool,
     *     tab?: string,
     * } $params
     *   - `id`: A rule you have, by its id. Left out: the flags describe
     *     one.
     *   - `mailbox`: The mailbox to test against, for a rule described by
     *     flags.
     *   - `name`: A name for the rule, up to 120 characters.
     *   - `from`: Mail from this sender: an address, a domain or a name.
     *   - `to`: Mail sent to this address.
     *   - `subject`: Mail with these words in its subject.
     *   - `hasWords`: Mail with these words anywhere in it.
     *   - `doesntHave`: Mail without these words.
     *   - `hasAttachment`: Mail that carries a file.
     *   - `larger`: Mail larger than this: bytes, or `5M`, `500K`.
     *   - `smaller`: Mail smaller than this: bytes, or `5M`, `500K`.
     *   - `skipInbox`: Archive it as it arrives.
     *   - `markRead`: Mark it read.
     *   - `star`: Star it.
     *   - `label`: Put this label on it, by name.
     *   - `forward`: Forward it to this address. Asks for a passkey.
     *   - `delete`: Move it to Trash.
     *   - `neverJunk`: Never send it to Junk.
     *   - `important`: Mark it important.
     *   - `neverImportant`: Never mark it important. Beats `important`.
     *   - `tab`: File it in this inbox tab.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/rules#rules.test
     */
    public function test(array $params = [], array $options = []): Types\RuleTest
    {
        return Types\RuleTest::fromArray(Wire::object($this->callCommand('rules.test', $params, $options)));
    }

    /**
     * Run a rule over the conversations already here, in the background.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{id: string} $params
     *   - `id`: The rule’s id, from `rules list`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/rules#rules.apply
     */
    public function apply(array $params, array $options = []): Types\RuleRun
    {
        return Types\RuleRun::fromArray(Wire::object($this->callCommand('rules.apply', $params, $options)));
    }

    /**
     * Turn a Gmail mailFilters.xml export into rules.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. May need a
     * passkey approval.
     *
     * @param array{mailbox: string, name: string, data: string} $params
     *   - `mailbox`: The mailbox the rules go on.
     *   - `name`: The file’s name.
     *   - `data`: The file, base64.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/rules#rules.import
     */
    public function import(array $params, array $options = []): Types\RuleImportReport
    {
        return Types\RuleImportReport::fromArray(Wire::object($this->callCommand('rules.import', $params, $options)));
    }
}
