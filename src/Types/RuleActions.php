<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** RuleActions, as Mailset answers it. */
final class RuleActions implements \JsonSerializable
{
    public function __construct(
        /** Archives it as it arrives. */
        public readonly ?bool $skipInbox = null,
        /** Marks it read. */
        public readonly ?bool $markRead = null,
        /** Stars it. */
        public readonly ?bool $star = null,
        /** Puts this label on it. */
        public readonly ?string $label = null,
        /** Forwards it to this address. */
        public readonly ?string $forward = null,
        /** Moves it to Trash. */
        public readonly ?bool $delete = null,
        /** Never sends it to Junk. */
        public readonly ?bool $neverJunk = null,
        /** Marks the conversation important. */
        public readonly ?bool $important = null,
        /** Keeps it from ever being marked important. Beats `important`. */
        public readonly ?bool $neverImportant = null,
        /** Files it in this inbox tab. */
        public readonly InboxTabName|string|null $tab = null,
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
            skipInbox: isset($data['skipInbox']) ? Wire::bool($data['skipInbox']) : null,
            markRead: isset($data['markRead']) ? Wire::bool($data['markRead']) : null,
            star: isset($data['star']) ? Wire::bool($data['star']) : null,
            label: isset($data['label']) ? Wire::string($data['label']) : null,
            forward: isset($data['forward']) ? Wire::string($data['forward']) : null,
            delete: isset($data['delete']) ? Wire::bool($data['delete']) : null,
            neverJunk: isset($data['neverJunk']) ? Wire::bool($data['neverJunk']) : null,
            important: isset($data['important']) ? Wire::bool($data['important']) : null,
            neverImportant: isset($data['neverImportant']) ? Wire::bool($data['neverImportant']) : null,
            tab: isset($data['tab']) ? Wire::enum(InboxTabName::class, $data['tab']) : null,
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [];
        if ($this->skipInbox !== null) {
            $out['skipInbox'] = $this->skipInbox;
        }
        if ($this->markRead !== null) {
            $out['markRead'] = $this->markRead;
        }
        if ($this->star !== null) {
            $out['star'] = $this->star;
        }
        if ($this->label !== null) {
            $out['label'] = $this->label;
        }
        if ($this->forward !== null) {
            $out['forward'] = $this->forward;
        }
        if ($this->delete !== null) {
            $out['delete'] = $this->delete;
        }
        if ($this->neverJunk !== null) {
            $out['neverJunk'] = $this->neverJunk;
        }
        if ($this->important !== null) {
            $out['important'] = $this->important;
        }
        if ($this->neverImportant !== null) {
            $out['neverImportant'] = $this->neverImportant;
        }
        if ($this->tab !== null) {
            $out['tab'] = $this->tab;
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
