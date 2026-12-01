<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset;

use Mailset\Internal\Transport;
use Mailset\Internal\Wire;

/**
 * Every public command of Mailset as a method, grouped as the API is:
 * `$mailset->domains->add(['name' => 'example.com'])`. `Client` extends it
 * with what's written by hand: `send`, `sendMany`, `key`, `webhooks`,
 * `approvals` and `request`.
 */
abstract class BaseClient
{
    /** `$mailset->settings`: get(), set(). */
    public readonly Resources\Settings $settings;

    /** `$mailset->push`: list(), remove(), test(). */
    public readonly Resources\Push $push;

    /** `$mailset->orgs`: list(), rename(). */
    public readonly Resources\Orgs $orgs;

    /**
     * `$mailset->members`: list(), invite(), role(), plan(), remove(),
     * deactivate(), reactivate(), restore(), delete().
     */
    public readonly Resources\Members $members;

    /** `$mailset->invites`: list(), revoke(), resend(), extend(). */
    public readonly Resources\Invites $invites;

    /** `$mailset->policies`: get(), set(). */
    public readonly Resources\Policies $policies;

    /** `$mailset->delivery`: search(). */
    public readonly Resources\Delivery $delivery;

    /** `$mailset->devices`: list(), revoke(), revokeOthers(). */
    public readonly Resources\Devices $devices;

    /** `$mailset->paperkey`: status(), rotate(). */
    public readonly Resources\Paperkey $paperkey;

    /** `$mailset->passkeys`: list(), remove(). */
    public readonly Resources\Passkeys $passkeys;

    /** `$mailset->tokens`: list(), create(), revoke(). */
    public readonly Resources\Tokens $tokens;

    /** `$mailset->keys`: list(), revoke(), renew(), resume(), update(). */
    public readonly Resources\Keys $keys;

    /** `$mailset->grants`: current(). */
    public readonly Resources\Grants $grants;

    /** `$mailset->audit`: list(). */
    public readonly Resources\Audit $audit;

    /** `$mailset->activity`: list(). */
    public readonly Resources\Activity $activity;

    /** `$mailset->storage`: usage(). */
    public readonly Resources\Storage $storage;

    /** `$mailset->exports`: start(), list(), cancel(), link(). */
    public readonly Resources\Exports $exports;

    /**
     * `$mailset->account`: deactivate(), deletionPlan(), delete(),
     * cancelDeletion().
     */
    public readonly Resources\Account $account;

    /**
     * `$mailset->domains`: list(), plan(), add(), parkPlan(), park(), check(),
     * dmarc(), apply(), sts(), remove(), postmaster(), logo(), verify(),
     * status(), connect().
     */
    public readonly Resources\Domains $domains;

    /** `$mailset->postmaster`: status(), connect(), disconnect(). */
    public readonly Resources\Postmaster $postmaster;

    /** `$mailset->dns`: status(), connect(), disconnect(). */
    public readonly Resources\Dns $dns;

    /**
     * `$mailset->senders`: connect(), disconnect(), accounts(), create(),
     * photo(), list(), keep(), get(), unsubscribe(), trash().
     */
    public readonly Resources\Senders $senders;

    /** `$mailset->routes`: list(), add(), check(), apply(), rotate(), remove(). */
    public readonly Resources\Routes $routes;

    /** `$mailset->sending`: submit(), status(), ->domains, ->suppressions. */
    public readonly Resources\Sending $sending;

    /** `$mailset->campaigns`: submit(), ->hook. */
    public readonly Resources\Campaigns $campaigns;

    /** `$mailset->hooks`: get(), set(), rotate(), remove(), test(). */
    public readonly Resources\Hooks $hooks;

    /** `$mailset->unsubscribes`: list(), remove(). */
    public readonly Resources\Unsubscribes $unsubscribes;

    /**
     * `$mailset->billing`: status(), usage(), upgrade(), portal(), switch(),
     * cancel(), resume(), payg(), balance(), topup(), autotopup(), ledger().
     */
    public readonly Resources\Billing $billing;

    /**
     * `$mailset->mailboxes`: list(), add(), grant(), revoke(), all(),
     * deletePlan(), delete(), receiving(), resume(), reassign(), name().
     */
    public readonly Resources\Mailboxes $mailboxes;

    /** `$mailset->delegates`: list(), add(), remove(). */
    public readonly Resources\Delegates $delegates;

    /**
     * `$mailset->groups`: list(), add(), update(), remove(), addMember(),
     * removeMember().
     */
    public readonly Resources\Groups $groups;

    /** `$mailset->avatars`: set(), remove(). */
    public readonly Resources\Avatars $avatars;

    /** `$mailset->addresses`: default(). */
    public readonly Resources\Addresses $addresses;

    /** `$mailset->aliases`: list(), add(), remove(). */
    public readonly Resources\Aliases $aliases;

    /** `$mailset->vacation`: list(), set(). */
    public readonly Resources\Vacation $vacation;

    /** `$mailset->forwarding`: list(), set(), remove(), resend(). */
    public readonly Resources\Forwarding $forwarding;

    /** `$mailset->imports`: start(), list(), cancel(). */
    public readonly Resources\Imports $imports;

    /**
     * `$mailset->threads`: list(), get(), update(), markAllRead(), count(),
     * updateAll(), search(), label(), assign(), snooze(), unsnooze(),
     * classify().
     */
    public readonly Resources\Threads $threads;

    /** `$mailset->codes`: latest(). */
    public readonly Resources\Codes $codes;

    /** `$mailset->notes`: add(). */
    public readonly Resources\Notes $notes;

    /** `$mailset->labels`: list(), create(), update(), remove(). */
    public readonly Resources\Labels $labels;

    /**
     * `$mailset->rules`: list(), add(), update(), remove(), reorder(), test(),
     * apply(), import().
     */
    public readonly Resources\Rules $rules;

    /**
     * `$mailset->messages`: send(), markUnread(), original(), star(),
     * delete(), report(), unsubscribe(), submit(), submitMany(), cancel(),
     * sendNow(), scheduled().
     */
    public readonly Resources\Messages $messages;

    /** `$mailset->blocks`: list(), add(), addMany(), remove(). */
    public readonly Resources\Blocks $blocks;

    /** `$mailset->attachments`: get(). */
    public readonly Resources\Attachments $attachments;

    /**
     * `$mailset->drafts`: save(), list(), remove(), attach(), detach(),
     * forward().
     */
    public readonly Resources\Drafts $drafts;

    /**
     * `$mailset->ai`: status(), source(), summarize(), replies(), draft(),
     * triage(), safe(), search(), explain(), report(), ->key, ->models.
     */
    public readonly Resources\Ai $ai;

    /** `$mailset->followups`: list(), dismiss(). */
    public readonly Resources\Followups $followups;

    /** `$mailset->tabrules`: list(), add(), remove(). */
    public readonly Resources\Tabrules $tabrules;

    /**
     * `$mailset->contacts`: list(), search(), get(), add(), update(),
     * remove(), duplicates(), merge(), import(), export(), others(), forget(),
     * ->photo.
     */
    public readonly Resources\Contacts $contacts;

    /** @internal Made by `Client`. */
    protected function __construct(protected readonly Transport $transport)
    {
        $this->settings = new Resources\Settings($transport);
        $this->push = new Resources\Push($transport);
        $this->orgs = new Resources\Orgs($transport);
        $this->members = new Resources\Members($transport);
        $this->invites = new Resources\Invites($transport);
        $this->policies = new Resources\Policies($transport);
        $this->delivery = new Resources\Delivery($transport);
        $this->devices = new Resources\Devices($transport);
        $this->paperkey = new Resources\Paperkey($transport);
        $this->passkeys = new Resources\Passkeys($transport);
        $this->tokens = new Resources\Tokens($transport);
        $this->keys = new Resources\Keys($transport);
        $this->grants = new Resources\Grants($transport);
        $this->audit = new Resources\Audit($transport);
        $this->activity = new Resources\Activity($transport);
        $this->storage = new Resources\Storage($transport);
        $this->exports = new Resources\Exports($transport);
        $this->account = new Resources\Account($transport);
        $this->domains = new Resources\Domains($transport);
        $this->postmaster = new Resources\Postmaster($transport);
        $this->dns = new Resources\Dns($transport);
        $this->senders = new Resources\Senders($transport);
        $this->routes = new Resources\Routes($transport);
        $this->sending = new Resources\Sending($transport);
        $this->campaigns = new Resources\Campaigns($transport);
        $this->hooks = new Resources\Hooks($transport);
        $this->unsubscribes = new Resources\Unsubscribes($transport);
        $this->billing = new Resources\Billing($transport);
        $this->mailboxes = new Resources\Mailboxes($transport);
        $this->delegates = new Resources\Delegates($transport);
        $this->groups = new Resources\Groups($transport);
        $this->avatars = new Resources\Avatars($transport);
        $this->addresses = new Resources\Addresses($transport);
        $this->aliases = new Resources\Aliases($transport);
        $this->vacation = new Resources\Vacation($transport);
        $this->forwarding = new Resources\Forwarding($transport);
        $this->imports = new Resources\Imports($transport);
        $this->threads = new Resources\Threads($transport);
        $this->codes = new Resources\Codes($transport);
        $this->notes = new Resources\Notes($transport);
        $this->labels = new Resources\Labels($transport);
        $this->rules = new Resources\Rules($transport);
        $this->messages = new Resources\Messages($transport);
        $this->blocks = new Resources\Blocks($transport);
        $this->attachments = new Resources\Attachments($transport);
        $this->drafts = new Resources\Drafts($transport);
        $this->ai = new Resources\Ai($transport);
        $this->followups = new Resources\Followups($transport);
        $this->tabrules = new Resources\Tabrules($transport);
        $this->contacts = new Resources\Contacts($transport);
    }

    /**
     * Show who you are signed in as.
     *
     * A MAILSET_KEY with any grant, or a MAILSET_TOKEN.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/whoami#whoami
     */
    public function whoami(array $params = [], array $options = []): Types\Me
    {
        return Types\Me::fromArray(Wire::object($this->transport->call('whoami', $params, $options)));
    }
}
