<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** ErrorBody, as Mailset answers it. */
final class ErrorBody implements \JsonSerializable
{
    public function __construct(
        /** What kind of refusal it is. The HTTP status follows from it. */
        public readonly ErrorBodyCode|string $code,
        /** The refusal in words, fit to show a person. */
        public readonly string $message,
        /**
         * On `invalid_input`: each field that was wrong.
         *
         * @var list<ErrorIssue>|null
         */
        public readonly ?array $issues = null,
        /** On `step_up_required`: the action a passkey has to approve. */
        public readonly ?StepUpPurpose $purpose = null,
        /** When mail was refused: why, as a short code. */
        public readonly SendRefusal|string|null $refusal = null,
        /**
         * On `limit_reached` for mail with a deadline: the soonest it could
         * go, in ms since the epoch. Send it again then, or with a later
         * deadline.
         */
        public readonly ?int $retryAt = null,
        /**
         * When a sending limit refused it: the page that lists every plan’s
         * limits, as a URL.
         */
        public readonly ?string $docs = null,
        /**
         * When Mailset support can raise the limit that refused it: where to
         * ask, as a URL.
         */
        public readonly ?string $support = null,
        /**
         * On `unauthorized`: this device was signed out for good, not just out
         * of time. Always true.
         */
        public readonly ?bool $revoked = null,
        /**
         * On a refused address: the one it likely meant, for the person to
         * pick or ignore.
         */
        public readonly ?string $suggestion = null,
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
            code: Wire::enum(ErrorBodyCode::class, $data['code'] ?? null),
            message: Wire::string($data['message'] ?? null),
            issues: isset($data['issues']) ? Wire::list($data['issues'], static fn (mixed $value) => ErrorIssue::fromArray(Wire::object($value))) : null,
            purpose: isset($data['purpose']) ? StepUpPurpose::fromArray(Wire::object($data['purpose'])) : null,
            refusal: isset($data['refusal']) ? Wire::enum(SendRefusal::class, $data['refusal']) : null,
            retryAt: isset($data['retryAt']) ? Wire::int($data['retryAt']) : null,
            docs: isset($data['docs']) ? Wire::string($data['docs']) : null,
            support: isset($data['support']) ? Wire::string($data['support']) : null,
            revoked: isset($data['revoked']) ? Wire::bool($data['revoked']) : null,
            suggestion: isset($data['suggestion']) ? Wire::string($data['suggestion']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'code' => $this->code,
            'message' => $this->message,
        ];
        if ($this->issues !== null) {
            $out['issues'] = $this->issues;
        }
        if ($this->purpose !== null) {
            $out['purpose'] = $this->purpose;
        }
        if ($this->refusal !== null) {
            $out['refusal'] = $this->refusal;
        }
        if ($this->retryAt !== null) {
            $out['retryAt'] = $this->retryAt;
        }
        if ($this->docs !== null) {
            $out['docs'] = $this->docs;
        }
        if ($this->support !== null) {
            $out['support'] = $this->support;
        }
        if ($this->revoked !== null) {
            $out['revoked'] = $this->revoked;
        }
        if ($this->suggestion !== null) {
            $out['suggestion'] = $this->suggestion;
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
