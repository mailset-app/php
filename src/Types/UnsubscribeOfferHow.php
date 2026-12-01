<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

/**
 * `oneClick`: Mailset asks the sender for you. `link`: the sender’s own page,
 * for you to open.
 *
 * A field of this type holds the case, or the string itself when Mailset sends
 * a value this version of the SDK doesn’t know yet.
 */
enum UnsubscribeOfferHow: string
{
    case OneClick = 'oneClick';
    case Link = 'link';
}
