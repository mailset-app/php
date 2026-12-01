<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Transport;

/** `$mailset->campaigns`: submit(), ->hook. */
class Campaigns extends Resource
{
    use \Mailset\Concerns\SubmitsCampaigns;

    /** `$mailset->campaigns->hook`: set(), rotate(). */
    public readonly CampaignsHook $hook;

    /** @internal Made by the client. */
    public function __construct(Transport $transport)
    {
        parent::__construct($transport);
        $this->hook = new CampaignsHook($transport);
    }
}
