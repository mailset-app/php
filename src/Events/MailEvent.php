<?php

declare(strict_types=1);

namespace Mailset\Events;

use Mailset\Internal\Wire;

/**
 * One event from your org's hook. Check its class (`BouncedEvent`,
 * `DeliveredEvent`…) or its `type`, and ignore a type you don't know yet:
 * it arrives as an `UnknownEvent`, every field in `raw`.
 */
abstract class MailEvent implements \JsonSerializable
{
    /** Stable for this happening: dedupe on it. */
    public readonly string $id;

    /** `queued`, `sent`, `delivered`, `bounced`, `complained`, `failed`, `expired`, `unsubscribed`, `test`, or a type this version doesn't know yet. */
    public readonly string $type;

    /** When it happened, in ms since the epoch. */
    public readonly int $at;

    /**
     * Every field as it came, those this version doesn't know yet included.
     *
     * @var array<string, mixed>
     */
    public readonly array $raw;

    /** The event as it came, so it's written back exactly. */
    private readonly ?\stdClass $wire;

    /**
     * @param array<string, mixed> $raw The event's fields, as Mailset sends them.
     */
    public function __construct(array $raw, ?\stdClass $wire = null)
    {
        $this->id = Wire::string($raw['id'] ?? null);
        $this->type = Wire::string($raw['type'] ?? null);
        $this->at = Wire::int($raw['at'] ?? null);
        $this->raw = $raw;
        $this->wire = $wire;
    }

    /**
     * The event of its own class, for its type.
     *
     * @param array<string, mixed> $raw
     */
    public static function fromArray(array $raw, ?\stdClass $wire = null): self
    {
        return match ($raw['type'] ?? null) {
            'queued' => new QueuedEvent($raw, $wire),
            'sent' => new SentEvent($raw, $wire),
            'delivered' => new DeliveredEvent($raw, $wire),
            'bounced' => new BouncedEvent($raw, $wire),
            'complained' => new ComplainedEvent($raw, $wire),
            'failed' => new FailedEvent($raw, $wire),
            'expired' => new ExpiredEvent($raw, $wire),
            'unsubscribed' => new UnsubscribedEvent($raw, $wire),
            'test' => new TestEvent($raw, $wire),
            default => new UnknownEvent($raw, $wire),
        };
    }

    /** The event as Mailset sent it, every field kept: what `json_encode` writes. */
    public function jsonSerialize(): \stdClass
    {
        if ($this->wire !== null) {
            $copy = json_decode(Wire::json($this->wire), false, 512, JSON_THROW_ON_ERROR);
            if ($copy instanceof \stdClass) {
                return $copy;
            }
        }

        return (object) $this->raw;
    }
}
