<?php

declare(strict_types=1);

namespace Mailset;

/** Mailset refused this one message of a batch. The rest are unaffected. */
final class NotSent implements \JsonSerializable
{
    /** Always false: a `Sent` is the other answer. */
    public readonly bool $ok;

    public function __construct(
        /** Its Message-ID, or null when the message couldn't even be built. */
        public readonly ?string $messageId,
        /** Why: Mailset's refusal, or what was wrong with the message. */
        public readonly MailsetException $error,
    ) {
        $this->ok = false;
    }

    /** @return array{ok: false, messageId: string|null, error: MailsetException} */
    public function jsonSerialize(): array
    {
        return ['ok' => false, 'messageId' => $this->messageId, 'error' => $this->error];
    }
}
