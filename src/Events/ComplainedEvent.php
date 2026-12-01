<?php

declare(strict_types=1);

namespace Mailset\Events;

/** The recipient marked it as spam. Stop writing to them. */
final class ComplainedEvent extends MessageEvent
{
}
