<?php

declare(strict_types=1);

namespace Mailset\Internal;

/**
 * @internal How the generated types read Mailset's JSON and write it back.
 *
 * Reading is lenient, as the spec asks: a value of the wrong kind becomes
 * that type's empty value instead of failing the whole answer, an unknown
 * field is ignored and an enum value this version doesn't know stays as its
 * string.
 */
final class Wire
{
    /** The flags every JSON this SDK writes uses. */
    public const JSON = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR;

    public static function string(mixed $value): string
    {
        return match (true) {
            is_string($value) => $value,
            is_int($value), is_float($value) => (string) $value,
            is_bool($value) => $value ? 'true' : 'false',
            default => '',
        };
    }

    public static function int(mixed $value): int
    {
        return match (true) {
            is_int($value) => $value,
            is_float($value) && is_finite($value) => (int) round($value),
            is_string($value) && is_numeric($value) => (int) round((float) $value),
            is_bool($value) => (int) $value,
            default => 0,
        };
    }

    public static function float(mixed $value): float
    {
        return match (true) {
            is_float($value), is_int($value) => (float) $value,
            is_string($value) && is_numeric($value) => (float) $value,
            default => 0.0,
        };
    }

    public static function bool(mixed $value): bool
    {
        return match (true) {
            is_bool($value) => $value,
            is_int($value), is_float($value) => $value != 0,
            default => false,
        };
    }

    /**
     * An object of the answer, as the array `json_decode` made of it.
     *
     * @return array<array-key, mixed>
     */
    public static function object(mixed $value): array
    {
        return is_array($value) ? $value : [];
    }

    /**
     * @template T
     * @param callable(mixed): T $item
     * @return list<T>
     */
    public static function list(mixed $value, callable $item): array
    {
        if (!is_array($value)) {
            return [];
        }
        $out = [];
        foreach ($value as $one) {
            $out[] = $item($one);
        }

        return $out;
    }

    /**
     * @template T
     * @param callable(mixed): T $item
     * @return array<string, T>
     */
    public static function map(mixed $value, callable $item): array
    {
        if (!is_array($value)) {
            return [];
        }
        $out = [];
        foreach ($value as $key => $one) {
            $out[(string) $key] = $item($one);
        }

        /** @var array<string, T> $out */
        return $out;
    }

    /**
     * @template T
     * @param callable(mixed): T $read
     * @return T|null
     */
    public static function nullable(mixed $value, callable $read): mixed
    {
        return $value === null ? null : $read($value);
    }

    /**
     * The enum's case for a value, or the value itself when this version of
     * the SDK doesn't know it yet.
     *
     * @template T of \BackedEnum
     * @param class-string<T> $enum
     * @return T|string
     */
    public static function enum(string $enum, mixed $value): \BackedEnum|string
    {
        $text = self::string($value);

        return $enum::tryFrom($text) ?? $text;
    }

    /** A value that may be one of several scalars: as it came. */
    public static function scalar(mixed $value): string|int|float|bool|null
    {
        return is_scalar($value) ? $value : null;
    }

    /**
     * A value that may be an object, a list or a scalar: each read its own way.
     *
     * @param (callable(mixed): mixed)|null $object
     * @param (callable(mixed): mixed)|null $list
     */
    public static function oneOf(mixed $value, ?callable $object, ?callable $list): mixed
    {
        if (!is_array($value)) {
            return self::scalar($value);
        }
        if ($list !== null && ($object === null || array_is_list($value))) {
            return $list($value);
        }

        return $object === null ? null : $object($value);
    }

    /**
     * A map, written back as the JSON object it was, even when empty.
     *
     * @param array<array-key, mixed> $map
     * @param (callable(mixed): mixed)|null $item
     */
    public static function mapOut(array $map, ?callable $item = null): \stdClass
    {
        return (object) ($item === null ? $map : array_map($item, $map));
    }

    /**
     * A value as plain arrays: what its JSON decodes to.
     *
     * @return array<string, mixed>
     */
    public static function toArray(\JsonSerializable $value): array
    {
        $decoded = json_decode(self::json($value), true, 512, JSON_THROW_ON_ERROR);

        return is_array($decoded) ? $decoded : [];
    }

    /** JSON as this SDK writes it: slashes and Unicode as they are. */
    public static function json(mixed $value): string
    {
        return json_encode($value, self::JSON);
    }

    /** base64url with no padding, as Mailset writes it. */
    public static function base64url(string $bytes): string
    {
        return rtrim(strtr(base64_encode($bytes), '+/', '-_'), '=');
    }

    /** The bytes of base64url text, or null when it isn't any. */
    public static function fromBase64url(string $text): ?string
    {
        if (preg_match('/^[A-Za-z0-9_-]*$/', $text) !== 1) {
            return null;
        }
        $bytes = base64_decode(strtr($text, '-_', '+/'), true);

        return $bytes === false ? null : $bytes;
    }
}
