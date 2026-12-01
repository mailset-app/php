<?php

declare(strict_types=1);

namespace Mailset;

/** One page of the delivery log, newest first. */
final class DeliveryPage implements \JsonSerializable
{
    /**
     * @param list<DeliveryLine> $lines
     */
    public function __construct(
        /** @var list<DeliveryLine> */
        public readonly array $lines,
        /** Pass it back as `cursor` for the next page. Null on the last one. */
        public readonly ?string $next,
    ) {
    }

    /** @return array{lines: list<DeliveryLine>, next: string|null} */
    public function jsonSerialize(): array
    {
        return ['lines' => $this->lines, 'next' => $this->next];
    }
}
