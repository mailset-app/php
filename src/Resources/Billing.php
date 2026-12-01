<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/**
 * `$mailset->billing`: status(), usage(), upgrade(), portal(), switch(),
 * cancel(), resume(), payg(), balance(), topup(), autotopup(), ledger().
 */
class Billing extends Resource
{
    /**
     * Your org’s plan, members, Mailset AI, the balance and this month’s use.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/billing#billing.status
     */
    public function status(array $params = [], array $options = []): Types\Billing
    {
        return Types\Billing::fromArray(Wire::object($this->callCommand('billing.status', $params, $options)));
    }

    /**
     * This month’s outside email, storage and AI against the plan, and what
     * went past it.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/billing#billing.usage
     */
    public function usage(array $params = [], array $options = []): Types\BillingUsageResult
    {
        return Types\BillingUsageResult::fromArray(Wire::object($this->callCommand('billing.usage', $params, $options)));
    }

    /**
     * Open Stripe Checkout for a plan.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: owner
     * or above.
     *
     * @param array{plan?: 'base'|'team', yearly?: bool} $params
     *   - `plan`: The plan: `base` or `team`. Defaults to "base".
     *   - `yearly`: Base only: billed once a year. Defaults to false.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/billing#billing.upgrade
     */
    public function upgrade(array $params = [], array $options = []): Types\BillingUpgradeResult
    {
        return Types\BillingUpgradeResult::fromArray(Wire::object($this->callCommand('billing.upgrade', $params, $options)));
    }

    /**
     * Owners.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: owner
     * or above.
     *
     * @param array{card?: bool} $params
     *   - `card`: Go straight to changing the card.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/billing#billing.portal
     */
    public function portal(array $params = [], array $options = []): Types\BillingPortalResult
    {
        return Types\BillingPortalResult::fromArray(Wire::object($this->callCommand('billing.portal', $params, $options)));
    }

    /**
     * Move a paying org to another plan, seats and all.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: owner
     * or above.
     *
     * @param array{plan?: 'base'|'team', yearly?: bool} $params
     *   - `plan`: The plan: `base` or `team`. Defaults to "base".
     *   - `yearly`: Base only: billed once a year. Defaults to false.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/billing#billing.switch
     */
    public function switch(array $params = [], array $options = []): Types\Billing
    {
        return Types\Billing::fromArray(Wire::object($this->callCommand('billing.switch', $params, $options)));
    }

    /**
     * End the plan when its paid period ends, saying why.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: owner
     * or above.
     *
     * @param array{
     *     reason: 'too_expensive'|'missing_features'|'switched_service'|'unused'|'customer_service'|'too_complex'|'low_quality'|'other',
     *     comment?: string,
     * } $params
     *   - `reason`: Why the plan is ending, one of the listed reasons.
     *   - `comment`: Anything to add, up to 1,000 characters.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/billing#billing.cancel
     */
    public function cancel(array $params, array $options = []): Types\Billing
    {
        return Types\Billing::fromArray(Wire::object($this->callCommand('billing.cancel', $params, $options)));
    }

    /**
     * Keep a plan that was set to end, so it renews again.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: owner
     * or above.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/billing#billing.resume
     */
    public function resume(array $params = [], array $options = []): Types\Billing
    {
        return Types\Billing::fromArray(Wire::object($this->callCommand('billing.resume', $params, $options)));
    }

    /**
     * Turn pay as you go on or off: on|off (with no card yet, it prints the
     * first top-up’s link).
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: owner
     * or above.
     *
     * @param array{state: 'on'|'off'} $params
     *   - `state`: `on` or `off`.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/billing#billing.payg
     */
    public function payg(array $params, array $options = []): Types\BillingPaygResult
    {
        return Types\BillingPaygResult::fromArray(Wire::object($this->callCommand('billing.payg', $params, $options)));
    }

    /**
     * The prepaid balance, what’s pending, and auto top-up.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/billing#billing.balance
     */
    public function balance(array $params = [], array $options = []): Types\Billing
    {
        return Types\Billing::fromArray(Wire::object($this->callCommand('billing.balance', $params, $options)));
    }

    /**
     * Add credit to the balance through Stripe Checkout.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: owner
     * or above.
     *
     * @param array{amount: int} $params
     *   - `amount`: How much credit to add, in whole units of the plan’s
     *     currency.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/billing#billing.topup
     */
    public function topup(array $params, array $options = []): Types\BillingTopupResult
    {
        return Types\BillingTopupResult::fromArray(Wire::object($this->callCommand('billing.topup', $params, $options)));
    }

    /**
     * Auto top-up.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: owner
     * or above.
     *
     * @param array{
     *     state?: 'on'|'off',
     *     threshold?: int,
     *     amount?: int,
     *     ceiling?: int,
     * } $params
     *   - `state`: `on` or `off`. Left out: as it is.
     *   - `threshold`: Top up when the balance falls below this, in whole
     *     units.
     *   - `amount`: How much each top-up adds, in whole units.
     *   - `ceiling`: The most auto top-ups may charge in a calendar month,
     *     in whole units.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/billing#billing.autotopup
     */
    public function autotopup(array $params = [], array $options = []): Types\Billing
    {
        return Types\Billing::fromArray(Wire::object($this->callCommand('billing.autotopup', $params, $options)));
    }

    /**
     * The balance’s credits and debits, newest first.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{limit?: int} $params
     *   - `limit`: How many lines to return, 1 to 500. Defaults to 50.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @return list<Types\LedgerLine>
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/billing#billing.ledger
     */
    public function ledger(array $params = [], array $options = []): array
    {
        return Wire::list($this->callCommand('billing.ledger', $params, $options), static fn (mixed $value) => Types\LedgerLine::fromArray(Wire::object($value)));
    }
}
