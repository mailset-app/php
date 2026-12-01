<?php

declare(strict_types=1);

namespace Mailset\Internal;

/**
 * @internal A credential, decoded: which kind it is, its API, and what signs.
 *
 * `MAILSET_KEY` is `msk1_` and `MAILSET_TOKEN` is `mst_`, each followed by
 * base64url JSON with a session token and a P-256 private key as a JWK. The
 * secrets live in a closure, so no dump, export or string form of a client
 * shows them.
 */
final class Credential
{
    public const KEY = 'key';

    public const TOKEN = 'token';

    private const KEY_PREFIX = 'msk1_';

    private const TOKEN_PREFIX = 'mst_';

    /** @param \Closure(): array{0: string, 1: \OpenSSLAsymmetricKey} $secrets */
    private function __construct(
        /** `key` or `token`. */
        public readonly string $kind,
        /** The API the credential names, or null. */
        public readonly ?string $api,
        private readonly \Closure $secrets,
    ) {
    }

    /** Whether text looks like an API token, to say which it isn't. */
    public static function looksLikeToken(#[\SensitiveParameter] string $text): bool
    {
        return str_starts_with(trim($text), self::TOKEN_PREFIX);
    }

    /**
     * The credential in some text, or null when it isn't one. Says nothing
     * about why: it's a secret.
     */
    public static function parse(#[\SensitiveParameter] string $text): ?self
    {
        $value = trim($text);
        $kind = match (true) {
            str_starts_with($value, self::KEY_PREFIX) => self::KEY,
            str_starts_with($value, self::TOKEN_PREFIX) => self::TOKEN,
            default => null,
        };
        if ($kind === null) {
            return null;
        }
        $prefix = $kind === self::KEY ? self::KEY_PREFIX : self::TOKEN_PREFIX;
        $bytes = Wire::fromBase64url(substr($value, strlen($prefix)));
        if ($bytes === null) {
            return null;
        }
        try {
            $parsed = json_decode($bytes, true, 16, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return null;
        }
        if (!is_array($parsed)) {
            return null;
        }
        $token = $parsed['token'] ?? null;
        $jwk = $parsed['privateKey'] ?? null;
        $api = $parsed['api'] ?? null;
        if (!is_string($token) || $token === '' || !is_array($jwk) || ($jwk['kty'] ?? null) !== 'EC') {
            return null;
        }
        if ($kind === self::KEY) {
            // An app key names its API, and its key is a whole P-256 JWK.
            if (!is_string($api) || $api === '' || filter_var($api, FILTER_VALIDATE_URL) === false) {
                return null;
            }
            if (($jwk['crv'] ?? null) !== 'P-256') {
                return null;
            }
            foreach (['x', 'y'] as $part) {
                if (!is_string($jwk[$part] ?? null) || $jwk[$part] === '') {
                    return null;
                }
            }
        }
        $d = $jwk['d'] ?? null;
        if (!is_string($d) || $d === '') {
            return null;
        }
        $key = self::privateKey($d);
        if ($key === null) {
            return null;
        }

        return new self(
            $kind,
            is_string($api) && $api !== '' ? $api : null,
            static fn (): array => [$token, $key],
        );
    }

    /** The session token, for `Authorization: Bearer`. */
    public function token(): string
    {
        return ($this->secrets)()[0];
    }

    /**
     * An ECDSA P-256 SHA-256 signature of the message, as Mailset reads it:
     * r then s, 32 bytes each, never DER.
     */
    public function sign(string $message): string
    {
        if (!openssl_sign($message, $der, ($this->secrets)()[1], OPENSSL_ALGO_SHA256) || !is_string($der)) {
            self::clearErrors();
            throw new \RuntimeException("The credential's key can't sign.");
        }

        return self::rawSignature($der);
    }

    /**
     * A DER ECDSA signature (`30 len 02 len r 02 len s`) as raw `r || s`.
     */
    public static function rawSignature(string $der): string
    {
        $at = 2;
        $length = ord($der[1] ?? "\0");
        if (($der[0] ?? '') !== "\x30") {
            throw new \RuntimeException("That isn't a DER signature.");
        }
        if ($length & 0x80) {
            $at += $length & 0x7f;
        }
        $raw = '';
        for ($part = 0; $part < 2; $part++) {
            if (($der[$at] ?? '') !== "\x02") {
                throw new \RuntimeException("That isn't a DER signature.");
            }
            $size = ord($der[$at + 1] ?? "\0");
            $number = ltrim(substr($der, $at + 2, $size), "\0");
            $raw .= str_pad($number, 32, "\0", STR_PAD_LEFT);
            $at += 2 + $size;
        }

        return $raw;
    }

    /**
     * The JWK's `d`, the P-256 scalar, as a key openssl signs with: wrapped in
     * the ASN.1 of an EC private key (RFC 5915), the same bytes around it for
     * every P-256 key.
     */
    private static function privateKey(#[\SensitiveParameter] string $d): ?\OpenSSLAsymmetricKey
    {
        $scalar = Wire::fromBase64url($d);
        if ($scalar === null || strlen($scalar) > 32) {
            return null;
        }
        $der = "\x30\x31\x02\x01\x01\x04\x20" . str_pad($scalar, 32, "\0", STR_PAD_LEFT)
            . "\xa0\x0a\x06\x08\x2a\x86\x48\xce\x3d\x03\x01\x07";
        $pem = "-----BEGIN EC PRIVATE KEY-----\n"
            . chunk_split(base64_encode($der), 64, "\n")
            . "-----END EC PRIVATE KEY-----\n";
        $key = openssl_pkey_get_private($pem);
        self::clearErrors();

        return $key === false ? null : $key;
    }

    /** openssl keeps its errors in a queue: empty it, so none surfaces somewhere else. */
    private static function clearErrors(): void
    {
        while (openssl_error_string() !== false) {
        }
    }

    /** @return array<string, string|null> */
    public function __debugInfo(): array
    {
        return ['kind' => $this->kind, 'api' => $this->api];
    }

    /** @return array<string, mixed> */
    public function __serialize(): array
    {
        throw new \LogicException("A Mailset credential can't be serialized.");
    }
}
