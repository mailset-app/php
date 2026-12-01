<?php

declare(strict_types=1);

namespace Mailset\Exception;

/**
 * The last try ran out of its `timeout` before Mailset answered: `unavailable`,
 * with no status, as a network failure is. Every try that timed out was tried
 * again first, with the same bytes. `$timedOut` is true on it alone.
 *
 * A client's own `http` option throws it to say a try ran out of time.
 */
class TimeoutException extends ConnectionException
{
}
