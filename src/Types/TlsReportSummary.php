<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** TlsReportSummary, as Mailset answers it. */
final class TlsReportSummary implements \JsonSerializable
{
    public function __construct(
        public readonly int $windowDays,
        public readonly int $reports,
        public readonly int $successes,
        public readonly int $failures,
        /**
         * Kinds of failure, most sessions first: `certificate-expired`.
         *
         * @var list<string>
         */
        public readonly array $failureTypes,
        /**
         * The DKIM-verified domains that reported failures.
         *
         * @var list<string>
         */
        public readonly array $failureReporters,
        public readonly ?int $lastAt,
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
            windowDays: Wire::int($data['windowDays'] ?? null),
            reports: Wire::int($data['reports'] ?? null),
            successes: Wire::int($data['successes'] ?? null),
            failures: Wire::int($data['failures'] ?? null),
            failureTypes: Wire::list($data['failureTypes'] ?? null, Wire::string(...)),
            failureReporters: Wire::list($data['failureReporters'] ?? null, Wire::string(...)),
            lastAt: isset($data['lastAt']) ? Wire::int($data['lastAt']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'windowDays' => $this->windowDays,
            'reports' => $this->reports,
            'successes' => $this->successes,
            'failures' => $this->failures,
            'failureTypes' => $this->failureTypes,
            'failureReporters' => $this->failureReporters,
            'lastAt' => $this->lastAt,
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
