<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** DmarcReportSummary, as Mailset answers it. */
final class DmarcReportSummary implements \JsonSerializable
{
    public function __construct(
        public readonly int $windowDays,
        public readonly int $reports,
        public readonly int $messages,
        /** Messages that passed DMARC. */
        public readonly int $passed,
        /**
         * The DKIM-verified domains that sent reports: `google.com`.
         *
         * @var list<string>
         */
        public readonly array $reporters,
        /**
         * The sources that failed, most messages first.
         *
         * @var list<DmarcSource>
         */
        public readonly array $failing,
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
            messages: Wire::int($data['messages'] ?? null),
            passed: Wire::int($data['passed'] ?? null),
            reporters: Wire::list($data['reporters'] ?? null, Wire::string(...)),
            failing: Wire::list($data['failing'] ?? null, static fn (mixed $value) => DmarcSource::fromArray(Wire::object($value))),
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
            'messages' => $this->messages,
            'passed' => $this->passed,
            'reporters' => $this->reporters,
            'failing' => $this->failing,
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
