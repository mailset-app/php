<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/**
 * SendingResult: one of several shapes.
 *
 * One of SendingResultQueued or SendingResultRefused: check which with
 * instanceof.
 */
abstract class SendingResult implements \JsonSerializable
{
    /**
     * Reads it from Mailset's JSON, decoded as arrays, as the variant it is.
     *
     * @param array<array-key, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        if (array_key_exists('id', $data) && ($data['state'] ?? null) === 'queued') {
            return SendingResultQueued::fromArray($data);
        }
        if (array_key_exists('refused', $data) && array_key_exists('reason', $data)) {
            return SendingResultRefused::fromArray($data);
        }

        return SendingResultQueued::fromArray($data);
    }

    /** The JSON Mailset sent, with its own field names. */
    abstract public function jsonSerialize(): object;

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
