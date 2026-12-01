<?php

declare(strict_types=1);

namespace Mailset;

/** An approval waiting for a passkey. */
final class Approval implements \JsonSerializable
{
    public function __construct(
        /** Pass it as the `approval` option once approved. */
        public readonly string $id,
        /** Where whoever approves opens it, on a device with their passkey. */
        public readonly string $url,
        /** When it stops waiting, in ms since the epoch. */
        public readonly int $expiresAt,
        /** What it approves. */
        public readonly PasskeyPurpose $purpose,
    ) {
    }

    /** @return array{id: string, url: string, expiresAt: int, purpose: PasskeyPurpose} */
    public function jsonSerialize(): array
    {
        return ['id' => $this->id, 'url' => $this->url, 'expiresAt' => $this->expiresAt, 'purpose' => $this->purpose];
    }
}
