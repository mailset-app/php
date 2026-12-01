<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** UnsubscribeOffer, as Mailset answers it. */
final class UnsubscribeOffer implements \JsonSerializable
{
    public function __construct(
        /**
         * `oneClick`: Mailset asks the sender for you. `link`: the sender’s
         * own page, for you to open.
         */
        public readonly UnsubscribeOfferHow|string $how,
        /** This mailbox already asked this sender to stop. */
        public readonly bool $done,
        /** The sender’s page, when `how` is `link`. */
        public readonly ?string $url = null,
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
            how: Wire::enum(UnsubscribeOfferHow::class, $data['how'] ?? null),
            done: Wire::bool($data['done'] ?? null),
            url: isset($data['url']) ? Wire::string($data['url']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'how' => $this->how,
            'done' => $this->done,
        ];
        if ($this->url !== null) {
            $out['url'] = $this->url;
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
