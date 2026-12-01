<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** One shape of SubmitResult. */
final class SubmitResultRefused extends SubmitResult
{
    public function __construct(
        /** Mailset refused this message. Always false. */
        public readonly bool $ok,
        /**
         * Why, as any refused call says it: a stable `code` and a `message`
         * for people.
         */
        public readonly ErrorBody $error,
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
            ok: Wire::bool($data['ok'] ?? null),
            error: ErrorBody::fromArray(Wire::object($data['error'] ?? null)),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'ok' => $this->ok,
            'error' => $this->error,
        ];

        return (object) $out;
    }
}
