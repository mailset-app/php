<?php

declare(strict_types=1);

namespace Mailset;

/**
 * Which client sent a message, from the `Mailset-Client` header its request
 * carried: one of Mailset's SDKs by its language, `cli`, `web`, `ios`, or
 * `other`. A name this version doesn't know yet still shows, as Mailset
 * names it.
 */
final class DeliveryClient implements \JsonSerializable
{
    public function __construct(
        /** @var 'typescript'|'python'|'go'|'ruby'|'php'|'java'|'rust'|'cli'|'web'|'ios'|'other'|string */
        public readonly string $name,
        /** Its version, as it said. Null for `other`. */
        public readonly ?string $version,
    ) {
    }

    /** @return array{name: string, version: string|null} */
    public function jsonSerialize(): array
    {
        return ['name' => $this->name, 'version' => $this->version];
    }
}
