<?php

declare(strict_types=1);

namespace Mailset;

use Mailset\Exception\PermissionException;
use Mailset\Internal\Credential;
use Mailset\Internal\Transport;

/**
 * Approvals for commands that need a passkey: `$mailset->approvals`. Only
 * an API token can ask for one, since a person approves it.
 *
 * A command that can stop for a passkey throws a `PasskeyRequiredException`
 * (`step_up_required`) whose `purpose` says what to approve. Open an
 * approval for it, hand its `url` to whoever approves, wait, and run the
 * command again with the `approval` option. Or give the client `onApproval`,
 * and it does all of that itself.
 */
final class Approvals
{
    /** @internal Made by the client. */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * Opens an approval for what a `step_up_required` refusal named.
     *
     * @param PasskeyPurpose|array{kind: string, id: string, org?: string|null} $purpose
     * @throws MailsetException
     */
    public function request(PasskeyPurpose|array $purpose): Approval
    {
        if ($this->transport->credential->kind === Credential::KEY) {
            throw new PermissionException(
                'forbidden',
                'An approval needs an API token (MAILSET_TOKEN): a person approves it with their passkey, and an app key is no person.',
                needs: 'MAILSET_TOKEN',
            );
        }
        if (is_array($purpose)) {
            $purpose = Transport::purposeOf($purpose)
                ?? throw new \InvalidArgumentException('A purpose has a kind and an id.');
        }
        $started = $this->transport->raw('POST', '/v1/approvals', $purpose);
        if (
            !is_array($started)
            || !is_string($started['id'] ?? null)
            || !is_string($started['approveUrl'] ?? null)
            || !(is_int($started['expiresAt'] ?? null) || is_float($started['expiresAt'] ?? null))
        ) {
            throw Transport::unreachable();
        }

        return new Approval($started['id'], $started['approveUrl'], (int) $started['expiresAt'], $purpose);
    }

    /**
     * Waits until it's approved, and answers the id to pass as `approval`.
     * Throws `forbidden` when it's refused or expires, and `expired` when
     * nobody approves it within `$timeout` seconds.
     *
     * @param float $timeout How long to wait, in seconds: 10 minutes unless told.
     * @param float $every How often to look, in seconds.
     * @throws MailsetException
     */
    public function wait(Approval|string $approval, float $timeout = 600, float $every = 2): string
    {
        $id = $approval instanceof Approval ? $approval->id : $approval;
        $until = microtime(true) + $timeout;
        while (microtime(true) < $until) {
            $view = $this->transport->raw('GET', '/v1/approvals/' . rawurlencode($id), null);
            $state = is_array($view) ? ($view['state'] ?? null) : null;
            if ($state === 'approved') {
                return $id;
            }
            if ($state === 'denied' || $state === 'expired') {
                throw new PermissionException(
                    'forbidden',
                    $state === 'denied' ? 'That approval was refused.' : 'That approval expired before anyone approved it.',
                );
            }
            usleep((int) round(max(0.0, $every) * 1_000_000));
        }
        throw new MailsetException('expired', 'Nobody approved it in time.');
    }
}
