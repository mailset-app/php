<?php

declare(strict_types=1);

namespace Mailset\Internal;

/**
 * @internal The whole RFC 5322 message, as Mailset's own mail is built:
 * headers in CRLF, names in quotes or RFC 2047 words, text and HTML in
 * quoted-printable, files in base64.
 */
final class Mime
{
    private const CRLF = "\r\n";

    private const LINE = 76;

    /** The longest name a header carries, in characters. */
    private const NAME_CHARS = 200;

    /** UTF-8 bytes in one encoded word: 60 base64 characters, 72 with its markers, under RFC 2047's 75. */
    private const WORD_BYTES = 45;

    /** Whitespace as JavaScript's `\s` reads it, Unicode spaces included. */
    private const SPACE = '[\s\p{Z}\x{FEFF}]';

    /** The endings a bare domain needs before it's taken for an address. */
    private const ENDINGS = 'com|org|net|edu|gov|io|co|ai|app|dev|pro|sh|me|so|to|fm|tv|gg|cc|xyz|info|biz|tech|blog|shop|store|site|page|cloud|email|news|studio|design|agency|online|eu|us|uk|ca|de|fr|es|it|nl|br|pt|au|jp|in|ch|se|no|dk|fi|pl|be|at|ie|nz|mx|ar';

    public static function isPlain(string $value): bool
    {
        return preg_match('/^[\x20-\x7e]*$/', $value) === 1;
    }

    public static function isUtf8(string $value): bool
    {
        return preg_match('//u', $value) === 1;
    }

    /**
     * A name fit for a header: one line, no control characters or marks that
     * turn text around, at most 200 characters. Null when nothing is left.
     */
    public static function headerName(?string $name): ?string
    {
        if ($name === null || $name === '') {
            return null;
        }
        $clean = preg_replace('/[\p{Cc}\x{202A}-\x{202E}\x{2066}-\x{2069}]/u', ' ', $name) ?? '';
        $clean = self::trim(preg_replace('/' . self::SPACE . '+/u', ' ', $clean) ?? '');
        $clean = self::trim(implode('', array_slice(self::chars($clean), 0, self::NAME_CHARS)));

        return $clean === '' ? null : $clean;
    }

    /**
     * One address with its name, as RFC 5322 writes it: `"Ana Souza" <ana@example.com>`.
     * Plain ASCII goes in quotes, its quotes and backslashes escaped; any
     * other name as encoded words. With no name, the address alone.
     * `$column` is where it starts on its line, after the header's name.
     */
    public static function address(?string $name, string $email, int $column = 0): string
    {
        $name = self::headerName($name);
        if ($name === null) {
            return $email;
        }
        $phrase = self::isPlain($name)
            ? '"' . addcslashes($name, '"\\') . '"'
            : self::encodedWords($name, $column);

        return "{$phrase} <{$email}>";
    }

    /**
     * RFC 2047 encoded words for text that isn't plain ASCII: each under 75
     * characters, each holding whole characters, folded onto lines of their
     * own. The first is shorter when it starts past `$column` 0, so its line
     * too keeps to 76 characters.
     */
    public static function encodedWords(string $text, int $column = 0): string
    {
        if (self::isPlain($text)) {
            return $text;
        }
        $words = [];
        $word = '';
        // A word is `=?UTF-8?B?` and `?=` around base64: 4 characters for every 3 bytes.
        $first = max(3, min(self::WORD_BYTES, intdiv(self::LINE - $column - 12, 4) * 3));
        foreach (self::chars($text) as $char) {
            $limit = $words === [] ? $first : self::WORD_BYTES;
            if ($word !== '' && strlen($word) + strlen($char) > $limit) {
                $words[] = $word;
                $word = '';
            }
            $word .= $char;
        }
        $words[] = $word;

        return implode(self::CRLF . ' ', array_map(
            static fn (string $part): string => '=?UTF-8?B?' . base64_encode($part) . '?=',
            $words,
        ));
    }

    /**
     * A list of addresses already written out, folded between them so a long
     * list keeps to short lines. `$width` is its header's name and colon:
     * 4 for "To: ".
     *
     * @param list<string> $items
     */
    public static function addressList(array $items, int $width = 4): string
    {
        $value = '';
        $last = count($items) - 1;
        foreach ($items as $index => $address) {
            $item = $address . ($index < $last ? ',' : '');
            $lines = explode(self::CRLF, $item);
            $first = strlen($lines[0]);
            if ($index > 0) {
                $fold = $width + 1 + $first > self::LINE;
                $value .= $fold ? self::CRLF . ' ' : ' ';
                $width = $fold ? 1 : $width + 1;
            }
            $value .= $item;
            $width = count($lines) > 1 ? strlen($lines[count($lines) - 1]) : $width + strlen($item);
        }

        return $value;
    }

    /** RFC 5322's date, in UTC. */
    public static function date(int $ms): string
    {
        return gmdate('D, j M Y H:i:s', intdiv($ms, 1000)) . ' +0000';
    }

    /**
     * Quoted-printable (RFC 2045), for text parts. Lines end in CRLF, and
     * none passes 76 characters: `=` at the end of a line joins it to the next.
     */
    public static function quotedPrintable(string $text): string
    {
        $bytes = preg_replace('/\r\n|\r|\n/', "\n", $text) ?? $text;
        $lines = [];
        $line = '';
        $length = strlen($bytes);
        for ($index = 0; $index < $length; $index++) {
            $byte = ord($bytes[$index]);
            if ($byte === 0x0a) {
                $lines[] = $line;
                $line = '';
                continue;
            }
            $atLineEnd = $index + 1 === $length || $bytes[$index + 1] === "\n";
            $literal = ($byte >= 33 && $byte <= 126 && $byte !== 61)
                || (($byte === 32 || $byte === 9) && !$atLineEnd);
            $piece = $literal ? $bytes[$index] : sprintf('=%02X', $byte);
            if (strlen($line) + strlen($piece) > self::LINE - 1) {
                $lines[] = $line . '=';
                $line = '';
            }
            $line .= $piece;
        }
        $lines[] = $line;

        return implode(self::CRLF, $lines);
    }

    /** The HTML twin of plain text: paragraphs, line breaks and written-out links, nothing else. */
    public static function htmlOfText(string $text): string
    {
        $text = preg_replace('/\r\n|\r/', "\n", $text) ?? $text;
        $paragraphs = preg_split('/\n{2,}/', $text) ?: [$text];

        return '<!doctype html><html><body>'
            . implode('', array_map(static fn (string $part): string => '<p>' . self::linked($part) . '</p>', $paragraphs))
            . '</body></html>';
    }

    /**
     * The whole message.
     *
     * @param array{
     *     from: string,
     *     to: list<string>,
     *     cc: list<string>,
     *     subject: string,
     *     text: string,
     *     html: string|null,
     *     files: list<array{name: string, contentType: string, bytes: string}>,
     *     date: int,
     *     messageId: string,
     *     extraHeaders: list<string>,
     * } $mail
     */
    public static function message(array $mail, string $boundary): string
    {
        $part = static fn (string $type, string $body): string => implode(self::CRLF, [
            "--{$boundary}",
            "Content-Type: {$type}; charset=UTF-8",
            'Content-Transfer-Encoding: quoted-printable',
            '',
            self::quotedPrintable($body),
        ]);
        $alternative = implode(self::CRLF, [
            $part('text/plain', $mail['text']),
            $part('text/html', $mail['html'] ?? self::htmlOfText($mail['text'])),
            "--{$boundary}--",
            '',
        ]);
        $headers = ["From: {$mail['from']}"];
        if ($mail['to'] !== []) {
            $headers[] = 'To: ' . self::addressList($mail['to']);
        }
        if ($mail['cc'] !== []) {
            $headers[] = 'Cc: ' . self::addressList($mail['cc']);
        }
        $headers[] = 'Subject: ' . self::encodedWords($mail['subject'], 9);
        $headers[] = 'Date: ' . self::date($mail['date']);
        $headers[] = "Message-ID: <{$mail['messageId']}>";
        array_push($headers, ...$mail['extraHeaders']);
        $headers[] = 'MIME-Version: 1.0';
        if ($mail['files'] === []) {
            return implode(self::CRLF, [
                ...$headers,
                "Content-Type: multipart/alternative; boundary=\"{$boundary}\"",
                '',
                $alternative,
            ]);
        }
        // Parsers find a delimiter by its start, so neither boundary may begin with the other.
        $mixed = "mixed_{$boundary}";

        return implode(self::CRLF, [
            ...$headers,
            "Content-Type: multipart/mixed; boundary=\"{$mixed}\"",
            '',
            "--{$mixed}",
            "Content-Type: multipart/alternative; boundary=\"{$boundary}\"",
            '',
            $alternative,
            ...array_map(static fn (array $file): string => self::filePart($mixed, $file), $mail['files']),
            "--{$mixed}--",
            '',
        ]);
    }

    /** @param array{name: string, contentType: string, bytes: string} $file */
    private static function filePart(string $boundary, array $file): string
    {
        $name = self::quotedName($file['name']);

        return implode(self::CRLF, [
            "--{$boundary}",
            "Content-Type: {$file['contentType']}; name={$name}",
            'Content-Transfer-Encoding: base64',
            "Content-Disposition: attachment; filename={$name}",
            '',
            rtrim(chunk_split(base64_encode($file['bytes']), self::LINE, self::CRLF), self::CRLF),
        ]);
    }

    /** A file name safe in a header's quotes; anything not plain as an encoded word. */
    private static function quotedName(string $name): string
    {
        $clean = preg_replace('/[\r\n"\\\\]/', '_', $name) ?? '';
        $clean = $clean === '' ? 'attachment' : $clean;

        return '"' . (self::isPlain($clean) ? $clean : '=?UTF-8?B?' . base64_encode($clean) . '?=') . '"';
    }

    /**
     * One paragraph of text as HTML: escaped, its line breaks as `<br>`, and
     * the addresses its writer wrote out (`https://…`, `www.…`) as links. A
     * bare domain stays text: spam filters count links.
     */
    private static function linked(string $text): string
    {
        $html = '';
        foreach (self::linkParts($text) as [$run, $href]) {
            $html .= $href === null
                ? str_replace("\n", '<br>', self::escaped($run))
                : '<a href="' . self::escaped($href) . '">' . self::escaped($run) . '</a>';
        }

        return $html;
    }

    /**
     * Text cut into runs, the web addresses its writer wrote out marked to
     * link (only http and https). An email address, a bare domain and an
     * address inside a longer word stay text.
     *
     * @return list<array{0: string, 1: string|null}>
     */
    private static function linkParts(string $text): array
    {
        $label = '[a-z0-9](?:[a-z0-9-]*[a-z0-9])?';
        $rest = '[^\s<>"\']*';
        $found = '~' . implode('|', [
            "[a-z0-9._%+-]+@(?:{$label}\\.)+[a-z]{2,}",
            "https?://{$rest}",
            "www\\.{$rest}",
            "(?:{$label}\\.)+(?:" . self::ENDINGS . ")(?![a-z0-9-])(?:[/?#]{$rest})?",
        ]) . '~iu';
        $parts = [];
        $at = 0;
        if (preg_match_all($found, $text, $matches, PREG_OFFSET_CAPTURE | PREG_SET_ORDER) === false) {
            return [[$text, null]];
        }
        foreach ($matches as $match) {
            [$whole, $start] = $match[0];
            $before = $start > 0 ? $text[$start - 1] : '';
            $written = self::trimmed($whole);
            // Part of a longer word, a path or an address: not a link of its own.
            $inside = preg_match('~[a-z0-9@/._-]~i', $before) === 1;
            $web = preg_match('~^https?://~i', $written) === 1;
            $email = str_contains($written, '@') && !$web;
            $bare = !$web && preg_match('~^www\.~i', $written) !== 1;
            self::push($parts, substr($text, $at, $start - $at));
            if ($inside || $email || $written === '' || $bare) {
                self::push($parts, $whole);
            } else {
                $href = $web ? $written : "https://{$written}";
                $host = parse_url($href, PHP_URL_HOST);
                if (is_string($host) && $host !== '') {
                    $parts[] = [$written, $href];
                } else {
                    self::push($parts, $written);
                }
                self::push($parts, substr($whole, strlen($written)));
            }
            $at = $start + strlen($whole);
        }
        self::push($parts, substr($text, $at));

        return $parts;
    }

    /**
     * Adds a run of plain text, joined to the run before when that one is plain too.
     *
     * @param list<array{0: string, 1: string|null}> $parts
     */
    private static function push(array &$parts, string $run): void
    {
        if ($run === '') {
            return;
        }
        $last = count($parts) - 1;
        if ($last >= 0 && $parts[$last][1] === null) {
            $parts[$last][0] .= $run;
        } else {
            $parts[] = [$run, null];
        }
    }

    /** Punctuation that ends the sentence, not the address. A bracket stays when the address opened it. */
    private static function trimmed(string $written): string
    {
        $address = $written;
        while ($address !== '') {
            $last = $address[strlen($address) - 1];
            if (str_contains('.,;:!?\'"', $last)
                || ($last === ')' && !str_contains($address, '('))
                || ($last === ']' && !str_contains($address, '['))) {
                $address = substr($address, 0, -1);
            } else {
                break;
            }
        }

        return $address;
    }

    private static function escaped(string $text): string
    {
        return str_replace(['&', '<', '>', '"'], ['&amp;', '&lt;', '&gt;', '&quot;'], $text);
    }

    /** @return list<string> */
    private static function chars(string $text): array
    {
        $chars = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY);

        return $chars === false ? [] : $chars;
    }

    /** Trims whitespace as JavaScript's `trim()` does, Unicode spaces included. */
    private static function trim(string $text): string
    {
        return preg_replace('/^' . self::SPACE . '+|' . self::SPACE . '+$/u', '', $text) ?? $text;
    }
}
