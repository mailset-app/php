<?php

declare(strict_types=1);

namespace Mailset;

/** One wrong field of an `invalid_input`. */
final class Issue implements \JsonSerializable
{
    /**
     * @param list<string|int> $path Which input field: its name, then any keys inside it.
     * @param string $message What's wrong with it.
     */
    public function __construct(
        public readonly array $path,
        public readonly string $message,
    ) {
    }

    /** @return array{path: list<string|int>, message: string} */
    public function jsonSerialize(): array
    {
        return ['path' => $this->path, 'message' => $this->message];
    }
}
