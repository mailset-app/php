<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Transport;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/**
 * `$mailset->contacts`: list(), search(), get(), add(), update(), remove(),
 * duplicates(), merge(), import(), export(), others(), forget(), ->photo.
 */
class Contacts extends Resource
{
    /** `$mailset->contacts->photo`: set(), remove(). */
    public readonly ContactsPhoto $photo;

    /** @internal Made by the client. */
    public function __construct(Transport $transport)
    {
        parent::__construct($transport);
        $this->photo = new ContactsPhoto($transport);
    }

    /**
     * List your contacts, by name.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{limit?: int, after?: string, label?: string} $params
     *   - `limit`: How many contacts a page holds, 1 to 200. Defaults to 50.
     *   - `after`: The `next` of the page before, for the page after it.
     *   - `label`: Only contacts with this label.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/contacts#contacts.list
     */
    public function list(array $params = [], array $options = []): Types\ContactPage
    {
        return Types\ContactPage::fromArray(Wire::object($this->callCommand('contacts.list', $params, $options)));
    }

    /**
     * Search your contacts: name, address, phone, company, notes, labels.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{query: string, limit?: int, after?: string} $params
     *   - `query`: What to find, in a name, address, phone, company, note or
     *     label.
     *   - `limit`: How many contacts a page holds, 1 to 200. Defaults to 50.
     *   - `after`: The `next` of the page before, for the page after it.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/contacts#contacts.search
     */
    public function search(array $params, array $options = []): Types\ContactPage
    {
        return Types\ContactPage::fromArray(Wire::object($this->callCommand('contacts.search', $params, $options)));
    }

    /**
     * Show one contact.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{id: string} $params
     *   - `id`: The contact’s id.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/contacts#contacts.get
     */
    public function get(array $params, array $options = []): Types\Contact
    {
        return Types\Contact::fromArray(Wire::object($this->callCommand('contacts.get', $params, $options)));
    }

    /**
     * Save someone.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{
     *     name?: string,
     *     firstName?: string,
     *     middleName?: string,
     *     lastName?: string,
     *     prefix?: string,
     *     suffix?: string,
     *     nickname?: string,
     *     company?: string,
     *     title?: string,
     *     department?: string,
     *     emails?: list<string|array{value: string, label?: string}>,
     *     phones?: list<string|array{value: string, label?: string}>,
     *     addresses?: list<string|array{value: string, label?: string}>,
     *     websites?: list<string|array{value: string, label?: string}>,
     *     birthday?: string,
     *     notes?: string,
     *     labels?: list<string>,
     *     other?: list<string|array{value: string, label?: string}>,
     * } $params
     *   - `name`: The full name as shown. Left empty, it is put together
     *     from the parts.
     *   - `firstName`: Their first name.
     *   - `middleName`: Their middle name.
     *   - `lastName`: Their last name.
     *   - `prefix`: What goes before the name: Dr.
     *   - `suffix`: What goes after it: Jr.
     *   - `nickname`: What you call them.
     *   - `company`: Where they work.
     *   - `title`: Their job title.
     *   - `department`: Their department.
     *   - `emails`: Addresses, the first is primary. Each is an address, or
     *     `{ value, label }`. Up to 20.
     *   - `emails[].value`: The address, number, URL or text.
     *   - `emails[].label`: What it’s for: `work`, `home`. Defaults to "".
     *   - `phones`: Phone numbers, each a number or `{ value, label }`. Up
     *     to 20.
     *   - `phones[].value`: The address, number, URL or text.
     *   - `phones[].label`: What it’s for: `work`, `home`. Defaults to "".
     *   - `addresses`: Postal addresses, each as text or `{ value, label }`.
     *     Up to 10.
     *   - `addresses[].value`: The address, number, URL or text.
     *   - `addresses[].label`: What it’s for: `work`, `home`. Defaults to
     *     "".
     *   - `websites`: Websites, each a URL or `{ value, label }`. Up to 10.
     *   - `websites[].value`: The address, number, URL or text.
     *   - `websites[].label`: What it’s for: `work`, `home`. Defaults to "".
     *   - `birthday`: Their birthday, as written: `1990-04-12`.
     *   - `notes`: Your own notes about them.
     *   - `labels`: The labels on the contact, by name. Up to 50.
     *   - `other`: Anything else a contact came with: events, relations,
     *     custom fields.
     *   - `other[].value`: The address, number, URL or text.
     *   - `other[].label`: What it’s for: `work`, `home`. Defaults to "".
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/contacts#contacts.add
     */
    public function add(array $params = [], array $options = []): Types\Contact
    {
        return Types\Contact::fromArray(Wire::object($this->callCommand('contacts.add', $params, $options)));
    }

    /**
     * Change a contact. Only the fields you pass change.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{
     *     name?: string,
     *     firstName?: string,
     *     middleName?: string,
     *     lastName?: string,
     *     prefix?: string,
     *     suffix?: string,
     *     nickname?: string,
     *     company?: string,
     *     title?: string,
     *     department?: string,
     *     emails?: list<string|array{value: string, label?: string}>,
     *     phones?: list<string|array{value: string, label?: string}>,
     *     addresses?: list<string|array{value: string, label?: string}>,
     *     websites?: list<string|array{value: string, label?: string}>,
     *     birthday?: string,
     *     notes?: string,
     *     labels?: list<string>,
     *     other?: list<string|array{value: string, label?: string}>,
     *     id: string,
     * } $params
     *   - `name`: The full name as shown. Left empty, it is put together
     *     from the parts.
     *   - `firstName`: Their first name.
     *   - `middleName`: Their middle name.
     *   - `lastName`: Their last name.
     *   - `prefix`: What goes before the name: Dr.
     *   - `suffix`: What goes after it: Jr.
     *   - `nickname`: What you call them.
     *   - `company`: Where they work.
     *   - `title`: Their job title.
     *   - `department`: Their department.
     *   - `emails`: Addresses, the first is primary. Each is an address, or
     *     `{ value, label }`. Up to 20.
     *   - `emails[].value`: The address, number, URL or text.
     *   - `emails[].label`: What it’s for: `work`, `home`. Defaults to "".
     *   - `phones`: Phone numbers, each a number or `{ value, label }`. Up
     *     to 20.
     *   - `phones[].value`: The address, number, URL or text.
     *   - `phones[].label`: What it’s for: `work`, `home`. Defaults to "".
     *   - `addresses`: Postal addresses, each as text or `{ value, label }`.
     *     Up to 10.
     *   - `addresses[].value`: The address, number, URL or text.
     *   - `addresses[].label`: What it’s for: `work`, `home`. Defaults to
     *     "".
     *   - `websites`: Websites, each a URL or `{ value, label }`. Up to 10.
     *   - `websites[].value`: The address, number, URL or text.
     *   - `websites[].label`: What it’s for: `work`, `home`. Defaults to "".
     *   - `birthday`: Their birthday, as written: `1990-04-12`.
     *   - `notes`: Your own notes about them.
     *   - `labels`: The labels on the contact, by name. Up to 50.
     *   - `other`: Anything else a contact came with: events, relations,
     *     custom fields.
     *   - `other[].value`: The address, number, URL or text.
     *   - `other[].label`: What it’s for: `work`, `home`. Defaults to "".
     *   - `id`: The contact’s id.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/contacts#contacts.update
     */
    public function update(array $params, array $options = []): Types\Contact
    {
        return Types\Contact::fromArray(Wire::object($this->callCommand('contacts.update', $params, $options)));
    }

    /**
     * Delete contacts and their photos.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{ids: list<string>} $params
     *   - `ids`: One contact’s id, or a list of up to 200.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/contacts#contacts.remove
     */
    public function remove(array $params, array $options = []): Types\ContactsRemoveResult
    {
        return Types\ContactsRemoveResult::fromArray(Wire::object($this->callCommand('contacts.remove', $params, $options)));
    }

    /**
     * Find contacts that look like the same person.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\DuplicateGroup>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/contacts#contacts.duplicates
     */
    public function duplicates(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('contacts.duplicates', $params, $options), static fn (mixed $value) => Types\DuplicateGroup::fromArray(Wire::object($value)));
    }

    /**
     * Merge duplicates.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{ids?: list<string>, all?: bool} $params
     *   - `ids`: The contacts to merge, 2 to 50. The first is kept.
     *   - `all`: Merge every group `contacts duplicates` finds.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/contacts#contacts.merge
     */
    public function merge(array $params = [], array $options = []): Types\MergeResult
    {
        return Types\MergeResult::fromArray(Wire::object($this->callCommand('contacts.merge', $params, $options)));
    }

    /**
     * Import a Google Contacts CSV or a vCard file.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{name: string, data: string} $params
     *   - `name`: The file’s name.
     *   - `data`: The file, base64.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/contacts#contacts.import
     */
    public function import(array $params, array $options = []): Types\ContactImportReport
    {
        return Types\ContactImportReport::fromArray(Wire::object($this->callCommand('contacts.import', $params, $options)));
    }

    /**
     * Print your contacts as vCard or CSV.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{format?: 'vcard'|'csv', photos?: bool} $params
     *   - `format`: `vcard` or `csv`. Defaults to "vcard".
     *   - `photos`: Inline each photo in a vCard. Defaults to true.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/contacts#contacts.export
     */
    public function export(array $params = [], array $options = []): Types\ContactExport
    {
        return Types\ContactExport::fromArray(Wire::object($this->callCommand('contacts.export', $params, $options)));
    }

    /**
     * People you’ve exchanged mail with and haven’t saved.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{limit?: int, after?: string, query?: string} $params
     *   - `limit`: How many people a page holds, 1 to 200. Defaults to 50.
     *   - `after`: The `next` of the page before, for the page after it.
     *   - `query`: Only people whose name or address has this in it.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/contacts#contacts.others
     */
    public function others(array $params = [], array $options = []): Types\OtherContactPage
    {
        return Types\OtherContactPage::fromArray(Wire::object($this->callCommand('contacts.others', $params, $options)));
    }

    /**
     * Take someone off your other contacts.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{address: string} $params
     *   - `address`: The person’s address.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/contacts#contacts.forget
     */
    public function forget(array $params, array $options = []): Types\ContactsForgetResult
    {
        return Types\ContactsForgetResult::fromArray(Wire::object($this->callCommand('contacts.forget', $params, $options)));
    }
}
