<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Dmarc, as Mailset answers it. */
final class Dmarc implements \JsonSerializable
{
    public function __construct(
        /**
         * What’s wrong with the record for mail Mailset sends, one sentence
         * each. Empty: nothing.
         *
         * @var list<string>
         */
        public readonly array $problems,
        /**
         * The record to publish instead, the owner’s policy kept. Null when
         * nothing needs changing.
         */
        public readonly ?string $fix,
        /**
         * Whether Mailset’s zone lets receivers send this domain’s reports to
         * Mailset.
         */
        public readonly bool $reportsAuthorized,
        public readonly DmarcReportSummary $reports,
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
            problems: Wire::list($data['problems'] ?? null, Wire::string(...)),
            fix: isset($data['fix']) ? Wire::string($data['fix']) : null,
            reportsAuthorized: Wire::bool($data['reportsAuthorized'] ?? null),
            reports: DmarcReportSummary::fromArray(Wire::object($data['reports'] ?? null)),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'problems' => $this->problems,
            'fix' => $this->fix,
            'reportsAuthorized' => $this->reportsAuthorized,
            'reports' => $this->reports,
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
