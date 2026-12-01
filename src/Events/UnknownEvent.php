<?php

declare(strict_types=1);

namespace Mailset\Events;

/** An event of a type this version of the SDK doesn’t know yet: its `type`, `id`, `at`, and every field in `raw`. */
final class UnknownEvent extends MailEvent
{
}
