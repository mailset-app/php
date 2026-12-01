<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/**
 * `$mailset->domains`: list(), plan(), add(), parkPlan(), park(), check(),
 * dmarc(), apply(), sts(), remove(), postmaster(), logo(), verify(), status(),
 * connect().
 */
class Domains extends Resource
{
    /**
     * List an org’s domains.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role:
     * member or above.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\Domain>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/domains#domains.list
     */
    public function list(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('domains.list', $params, $options), static fn (mixed $value) => Types\Domain::fromArray(Wire::object($value)));
    }

    /**
     * Show what adding a domain would change.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{name: string, sending?: bool} $params
     *   - `name`: The domain’s name, such as `example.com`.
     *   - `sending`: Sending only: just the records sending needs, with MX
     *     and SPF left as they are. Defaults to false.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/domains#domains.plan
     */
    public function plan(array $params, array $options = []): Types\DomainPlan
    {
        return Types\DomainPlan::fromArray(Wire::object($this->callCommand('domains.plan', $params, $options)));
    }

    /**
     * Add a domain and get its DNS records.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{name: string, sending?: bool} $params
     *   - `name`: The domain’s name, such as `example.com`.
     *   - `sending`: Sending only: its mail keeps arriving where it does
     *     today, so it needs only the DKIM, bounce and DMARC records, and a
     *     domain key sends as the addresses it names there. Defaults to false.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/domains#domains.add
     */
    public function add(array $params, array $options = []): Types\Domain
    {
        return Types\Domain::fromArray(Wire::object($this->callCommand('domains.add', $params, $options)));
    }

    /**
     * Show what parking a domain would change.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{name: string} $params
     *   - `name`: The domain’s name, such as `example.com`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/domains#domains.parkPlan
     */
    public function parkPlan(array $params, array $options = []): Types\DomainPlan
    {
        return Types\DomainPlan::fromArray(Wire::object($this->callCommand('domains.parkPlan', $params, $options)));
    }

    /**
     * Park a domain: no mail to or from it, and nobody can spoof it.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{name: string} $params
     *   - `name`: The domain’s name, such as `example.com`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/domains#domains.park
     */
    public function park(array $params, array $options = []): Types\Domain
    {
        return Types\Domain::fromArray(Wire::object($this->callCommand('domains.park', $params, $options)));
    }

    /**
     * Check a domain’s DNS records now.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role:
     * member or above.
     *
     * @param array{name: string} $params
     *   - `name`: The domain’s name, such as `example.com`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/domains#domains.check
     */
    public function check(array $params, array $options = []): Types\Domain
    {
        return Types\Domain::fromArray(Wire::object($this->callCommand('domains.check', $params, $options)));
    }

    /**
     * Show a domain’s DMARC: what’s wrong with the record, its pass rate and
     * the sources that fail.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role:
     * member or above. May need a passkey approval.
     *
     * @param array{
     *     name: string,
     *     policy?: 'none'|'quarantine'|'reject',
     *     anyway?: bool,
     * } $params
     *   - `name`: The domain’s name, such as `example.com`.
     *   - `policy`: The DMARC policy to publish: `none`, `quarantine` or
     *     `reject`. Left out: only show where it stands.
     *   - `anyway`: Raise it before reports show the mail passing. Defaults
     *     to false.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/domains#domains.dmarc
     */
    public function dmarc(array $params, array $options = []): Types\DomainDmarcAnswer
    {
        return Types\DomainDmarcAnswer::fromArray(Wire::object($this->callCommand('domains.dmarc', $params, $options)));
    }

    /**
     * Write a domain’s records to its DNS host.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{
     *     name: string,
     *     sending?: bool,
     *     onlyMailset?: bool,
     *     dropLeftovers?: bool|list<string>,
     *     includeTracking?: bool,
     *     anyway?: bool,
     * } $params
     *   - `name`: The domain’s name, such as `example.com`.
     *   - `sending`: Only the DKIM and bounce records: the domain sends, and
     *     its mail still arrives where it does today. Defaults to false.
     *   - `onlyMailset`: Mailset is the only thing that sends as this
     *     domain: SPF names only Mailset, and every other DKIM key is deleted.
     *     For a domain that left Google or another provider for good. Defaults
     *     to false.
     *   - `dropLeftovers`: The old providers whose records go, by id, as
     *     `domains plan` lists them: bounce, DKIM, SPF, verification and, once
     *     mail comes here, MX. Never what Mailset wrote. A bare flag is
     *     refused with the ids found.
     *   - `includeTracking`: With --drop-leftovers: their tracking records
     *     too, which old links still use. Defaults to false.
     *   - `anyway`: With --drop-leftovers: without DMARC reports showing
     *     they stopped sending. Defaults to false.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/domains#domains.apply
     */
    public function apply(array $params, array $options = []): Types\DomainApplied
    {
        return Types\DomainApplied::fromArray(Wire::object($this->callCommand('domains.apply', $params, $options)));
    }

    /**
     * Set a domain’s MTA-STS mode: testing or enforce.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{name: string, mode: 'testing'|'enforce'} $params
     *   - `name`: The domain’s name.
     *   - `mode`: `testing`: senders report TLS failures and deliver anyway.
     *     `enforce`: they refuse to deliver without TLS.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/domains#domains.sts
     */
    public function sts(array $params, array $options = []): Types\DomainStsChanged
    {
        return Types\DomainStsChanged::fromArray(Wire::object($this->callCommand('domains.sts', $params, $options)));
    }

    /**
     * Remove a domain.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{name: string} $params
     *   - `name`: The domain’s name, such as `example.com`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/domains#domains.remove
     */
    public function remove(array $params, array $options = []): Types\DomainsRemoveResult
    {
        return Types\DomainsRemoveResult::fromArray(Wire::object($this->callCommand('domains.remove', $params, $options)));
    }

    /**
     * Gmail’s view of a domain, from Google Postmaster Tools.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{name: string, token?: string} $params
     *   - `name`: The domain’s name, such as `example.com`.
     *   - `token`: The TXT value Postmaster Tools shows for the domain.
     *     Given, Mailset writes that record and checks it.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/domains#domains.postmaster
     */
    public function postmaster(array $params, array $options = []): Types\PostmasterDomain
    {
        return Types\PostmasterDomain::fromArray(Wire::object($this->callCommand('domains.postmaster', $params, $options)));
    }

    /**
     * A domain’s brand logo (BIMI).
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{
     *     name: string,
     *     file?: string,
     *     fileName?: string,
     *     title?: string,
     *     certificate?: string,
     *     remove?: bool,
     * } $params
     *   - `name`: The domain’s name, such as `example.com`.
     *   - `file`: The SVG, base64.
     *   - `fileName`: The SVG file’s name.
     *   - `title`: The brand’s name, the logo’s `<title>`. The org’s name
     *     when left out.
     *   - `certificate`: The https URL of the logo’s VMC or CMC certificate,
     *     or `none` to take it off.
     *   - `remove`: Take the logo off the domain. Defaults to false.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/domains#domains.logo
     */
    public function logo(array $params, array $options = []): Types\BrandLogo
    {
        return Types\BrandLogo::fromArray(Wire::object($this->callCommand('domains.logo', $params, $options)));
    }

    /**
     * Add the TXT record a service asks for to prove a domain (Google, Yahoo,
     * Apple, Microsoft, Facebook).
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above. May need a passkey approval.
     *
     * @param array{name: string, txt: string, host?: string} $params
     *   - `name`: The domain’s name, such as `example.com`.
     *   - `txt`: The TXT value the service asks for, as it shows it.
     *   - `host`: The name under the domain the record goes on, when the
     *     service names one. Left out: the domain itself.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/domains#domains.verify
     */
    public function verify(array $params, array $options = []): Types\Verification
    {
        return Types\Verification::fromArray(Wire::object($this->callCommand('domains.verify', $params, $options)));
    }

    /**
     * A domain’s setup checklist: where each step stands and the next command
     * for it, steps on other sites included.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{name: string} $params
     *   - `name`: The domain’s name, such as `example.com`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/domains#domains.status
     */
    public function status(array $params, array $options = []): Types\DomainChecklist
    {
        return Types\DomainChecklist::fromArray(Wire::object($this->callCommand('domains.status', $params, $options)));
    }

    /**
     * One-click setup: a link to the DNS host’s own page, where you approve
     * Mailset’s records once, for a host Mailset can’t write that supports
     * Domain Connect.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{name: string, sending?: bool} $params
     *   - `name`: The domain’s name, such as `example.com`.
     *   - `sending`: Only what sending needs: the DKIM and bounce records.
     *     Defaults to false.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/domains#domains.connect
     */
    public function connect(array $params, array $options = []): Types\DomainConnect
    {
        return Types\DomainConnect::fromArray(Wire::object($this->callCommand('domains.connect', $params, $options)));
    }
}
