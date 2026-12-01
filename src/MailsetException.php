<?php

declare(strict_types=1);

namespace Mailset;

use Mailset\Internal\CommandTable;

/**
 * Mailset refused, or couldn't be reached.
 *
 * `$errorCode` is Mailset's code, a stable string such as `forbidden` or
 * `limit_reached` (`getCode()` answers it too, as PDOException's does), and
 * `getMessage()` its words for people, unchanged. Catch
 * this class for every refusal, or one of its families in
 * `Mailset\Exception` (`RateLimitException`, `PermissionException`…). Its
 * string form, what an uncaught one prints, ends with `help`: the docs' link
 * for the code and where to ask.
 */
class MailsetException extends \RuntimeException implements \JsonSerializable
{
    /** Mailset's code: `forbidden`, `limit_reached`, `invalid_input`… Stable: branch on it. */
    public readonly string $errorCode;

    /** The HTTP status Mailset answered with, or null when it didn't answer. */
    public readonly ?int $status;

    /**
     * True when the last try ran out of its `timeout` before Mailset answered:
     * a `TimeoutException`, whose code is `unavailable`, as for a network
     * failure. False on every other error.
     */
    public readonly bool $timedOut;

    /**
     * Why mail was refused, when it was. `recipient`: that address can't get
     * mail (its domain takes none, or it bounced or reported spam before), so
     * ask the person to check it. `mail_domain`: a domain key was asked for a
     * domain that holds team mailboxes; make a key for one mailbox instead.
     * Others: `domain_pending`, `domain_blocked`, `provider_refused`, and any
     * this version doesn't know yet, as text. An Apple Hide My Email address,
     * a temporary inbox or someone who unsubscribed is never a refusal: see
     * `Sent::$skipped`.
     */
    public readonly ?string $refusal;

    /**
     * On `limit_reached` for mail with a `deliverBy`: the soonest it could go,
     * in ms since the epoch. Send it again then, or with a later `deliverBy`.
     */
    public readonly ?int $retryAt;

    /**
     * On `invalid_input`: each field that was wrong, and what's wrong with it.
     *
     * @var list<Issue>
     */
    public readonly array $issues;

    /** On `step_up_required`: what a passkey has to approve. See `Client::$approvals`. */
    public readonly ?PasskeyPurpose $purpose;

    /** The command that was refused, by its id, when it was one. */
    public readonly ?string $command;

    /**
     * When this credential can't run the command: the one that can,
     * `MAILSET_TOKEN` or `MAILSET_KEY`, with the grant it needs.
     */
    public readonly ?string $needs;

    /** Where the docs say what this code means and what to do. */
    public readonly string $docs;

    /** The docs' link and where to ask, in one line: what a log should keep beside the message. */
    public readonly string $help;

    /**
     * @param string $code Mailset's code: `forbidden`, `limit_reached`…
     * @param string $message Mailset's words for people.
     * @param list<Issue> $issues
     */
    public function __construct(
        string $code,
        string $message,
        ?string $refusal = null,
        ?int $retryAt = null,
        ?int $status = null,
        array $issues = [],
        ?PasskeyPurpose $purpose = null,
        ?string $command = null,
        ?string $needs = null,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, 0, $previous);
        // Mailset's codes are words, as PDOException's are: getCode() answers the string.
        $this->code = $code;
        $this->errorCode = $code;
        $this->status = $status;
        $this->timedOut = $this instanceof Exception\TimeoutException;
        $this->refusal = $refusal;
        $this->retryAt = $retryAt;
        $this->issues = $issues;
        $this->purpose = $purpose;
        $this->command = $command;
        $this->needs = $needs;
        $this->docs = CommandTable::ERROR_DOCS . '#' . $code;
        $this->help = "Docs: {$this->docs}. Ask us: " . CommandTable::SUPPORT;
    }

    /**
     * The exception for a code: its family's class (`forbidden` is a
     * `PermissionException`), or this one for a code with no family.
     *
     * @param list<Issue> $issues
     */
    public static function of(
        string $code,
        string $message,
        ?string $refusal = null,
        ?int $retryAt = null,
        ?int $status = null,
        array $issues = [],
        ?PasskeyPurpose $purpose = null,
        ?string $command = null,
        ?string $needs = null,
        ?\Throwable $previous = null,
    ): self {
        $class = match ($code) {
            'unauthorized' => Exception\AuthenticationException::class,
            'forbidden' => Exception\PermissionException::class,
            'invalid_input' => Exception\InvalidRequestException::class,
            'not_found' => Exception\NotFoundException::class,
            'conflict' => Exception\ConflictException::class,
            'limit_reached' => Exception\RateLimitException::class,
            'step_up_required' => Exception\PasskeyRequiredException::class,
            'unavailable' => Exception\ConnectionException::class,
            'internal' => Exception\ServerException::class,
            default => self::class,
        };

        return new $class($code, $message, $refusal, $retryAt, $status, $issues, $purpose, $command, $needs, $previous);
    }

    /** What an uncaught one prints: the message, where, the trace, then the help line. */
    public function __toString(): string
    {
        return parent::__toString() . "\n" . $this->help;
    }

    /**
     * Every field, for a log line: `json_encode($error)`.
     *
     * @return array{code: string, message: string, status: int|null, timedOut: bool, refusal: string|null, retryAt: int|null, issues: list<Issue>, purpose: PasskeyPurpose|null, command: string|null, needs: string|null, docs: string, help: string}
     */
    public function jsonSerialize(): array
    {
        return [
            'code' => $this->errorCode,
            'message' => $this->getMessage(),
            'status' => $this->status,
            'timedOut' => $this->timedOut,
            'refusal' => $this->refusal,
            'retryAt' => $this->retryAt,
            'issues' => $this->issues,
            'purpose' => $this->purpose,
            'command' => $this->command,
            'needs' => $this->needs,
            'docs' => $this->docs,
            'help' => $this->help,
        ];
    }
}
