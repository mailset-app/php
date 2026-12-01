<?php

declare(strict_types=1);

namespace Mailset\Internal;

/**
 * @internal What every group of commands (`$mailset->domains`,
 * `$mailset->sending->domains`) is: the client's transport, and one way to
 * call a command through it.
 */
abstract class Resource
{
    /** @internal Made by the client. */
    public function __construct(protected readonly Transport $transport)
    {
    }

    /**
     * Runs one command by its id: its `data`, decoded as arrays.
     *
     * @param array<array-key, mixed>|object $params
     * @param array<string, mixed> $options
     */
    protected function callCommand(string $id, array|object $params, array $options): mixed
    {
        return $this->transport->call($id, $params, $options);
    }

    /** @return array<string, string> */
    public function __debugInfo(): array
    {
        return ['group' => static::class];
    }
}
