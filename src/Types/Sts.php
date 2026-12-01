<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Sts, as Mailset answers it. */
final class Sts implements \JsonSerializable
{
    public function __construct(
        public readonly StsMode|string $mode,
        public readonly StsState|string $state,
        /**
         * What’s wrong or what it’s waiting for. Null when there’s nothing to
         * say.
         */
        public readonly ?string $detail,
        public readonly TlsReportSummary $reports,
        public readonly MxCertificate $mxCertificate,
        /**
         * Why `enforce` would be refused, as of the last check. Empty: it’s
         * allowed.
         *
         * @var list<string>
         */
        public readonly array $enforceBlockers,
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
            mode: Wire::enum(StsMode::class, $data['mode'] ?? null),
            state: Wire::enum(StsState::class, $data['state'] ?? null),
            detail: isset($data['detail']) ? Wire::string($data['detail']) : null,
            reports: TlsReportSummary::fromArray(Wire::object($data['reports'] ?? null)),
            mxCertificate: MxCertificate::fromArray(Wire::object($data['mxCertificate'] ?? null)),
            enforceBlockers: Wire::list($data['enforceBlockers'] ?? null, Wire::string(...)),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'mode' => $this->mode,
            'state' => $this->state,
            'detail' => $this->detail,
            'reports' => $this->reports,
            'mxCertificate' => $this->mxCertificate,
            'enforceBlockers' => $this->enforceBlockers,
        ];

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
