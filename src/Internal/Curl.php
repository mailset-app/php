<?php

declare(strict_types=1);

namespace Mailset\Internal;

use Mailset\Exception\TimeoutException;

/**
 * @internal The client's HTTP, over ext-curl: one handle per client, so
 * calls reuse their connection. A failure to get any answer throws, a
 * `TimeoutException` when the try ran out of time; any answer, a 5xx
 * included, is returned for the transport to read.
 */
final class Curl
{
    private ?\CurlHandle $handle = null;

    /**
     * @param array{method: string, url: string, headers: array<string, string>, body: string, timeout: float} $request
     * @return array{status: int, headers: array<string, string>, body: string}
     */
    public function __invoke(array $request): array
    {
        $url = $request['url'];
        if ($url === '') {
            throw new \RuntimeException('No URL.');
        }
        $this->handle ??= curl_init() ?: throw new \RuntimeException('curl_init failed.');
        $handle = $this->handle;
        curl_reset($handle);
        $lines = ['Expect:'];
        foreach ($request['headers'] as $name => $value) {
            $lines[] = "{$name}: {$value}";
        }
        $headers = [];
        $timeout = max(1, (int) ceil($request['timeout'] * 1000));
        $options = [
            CURLOPT_URL => $url,
            CURLOPT_HTTPHEADER => $lines,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_TIMEOUT_MS => $timeout,
            CURLOPT_CONNECTTIMEOUT_MS => $timeout,
            CURLOPT_NOSIGNAL => true,
            CURLOPT_ENCODING => '',
            CURLOPT_HEADERFUNCTION => static function (\CurlHandle $handle, string $line) use (&$headers): int {
                $parts = explode(':', $line, 2);
                if (count($parts) === 2) {
                    $headers[strtolower(trim($parts[0]))] = trim($parts[1]);
                }

                return strlen($line);
            },
        ];
        if ($request['method'] === 'POST') {
            $options[CURLOPT_POST] = true;
            $options[CURLOPT_POSTFIELDS] = $request['body'];
        } else {
            $options[CURLOPT_HTTPGET] = true;
        }
        if (defined('CURLOPT_PROTOCOLS_STR')) {
            $options[CURLOPT_PROTOCOLS_STR] = 'http,https';
        }
        curl_setopt_array($handle, $options);
        $body = curl_exec($handle);
        if (!is_string($body)) {
            $error = curl_error($handle);
            $timedOut = curl_errno($handle) === CURLE_OPERATION_TIMEDOUT;
            $this->handle = null;
            if ($timedOut) {
                throw new TimeoutException('unavailable', $error !== '' ? $error : 'The try ran out of time.');
            }
            throw new \RuntimeException($error !== '' ? $error : 'No answer.');
        }

        return [
            'status' => (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE),
            'headers' => $headers,
            'body' => $body,
        ];
    }
}
