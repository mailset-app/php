<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** PhishingWarning, as Mailset answers it. */
final class PhishingWarning implements \JsonSerializable
{
    public function __construct(
        /** The domain the mail really came from. */
        public readonly string $domain,
        /**
         * The domain or name it passes itself off as. Null when it imitates
         * nobody known.
         */
        public readonly ?string $imitates,
        /** The check it failed, such as DMARC. Null when none did. */
        public readonly ?string $failed,
        /**
         * What it does that looks like fraud: a `lookalike` domain, a
         * `payment` ask, a request for `credentials`, or a risky `attachment`.
         */
        public readonly PhishingWarningReason|string|null $reason = null,
    ) {
    }

    /**
     * Reads it from Mailset's JSON, decoded as arrays. An unknown field is
     * ignored and a missing optional one is null.
     *
     * @param array<array-key, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            domain: Wire::string($data['domain'] ?? null),
            imitates: isset($data['imitates']) ? Wire::string($data['imitates']) : null,
            failed: isset($data['failed']) ? Wire::string($data['failed']) : null,
            reason: isset($data['reason']) ? Wire::enum(PhishingWarningReason::class, $data['reason']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'domain' => $this->domain,
            'imitates' => $this->imitates,
            'failed' => $this->failed,
        ];
        if ($this->reason !== null) {
            $out['reason'] = $this->reason;
        }

        return (object) $out;
    }

    /**
     * The answer as plain arrays, with the API's own field names.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Wire::toArray($this);
    }
}
