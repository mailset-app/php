<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Resources;

use Mailset\Internal\Resource;
use Mailset\Internal\Transport;
use Mailset\Internal\Wire;
use Mailset\MailsetException;
use Mailset\Types;

/**
 * `$mailset->ai`: status(), source(), summarize(), replies(), draft(),
 * triage(), safe(), search(), explain(), report(), ->key, ->models.
 */
class Ai extends Resource
{
    /** `$mailset->ai->key`: set(), remove(), check(). */
    public readonly AiKey $key;

    /** `$mailset->ai->models`: get(), set(). */
    public readonly AiModels $models;

    /** @internal Made by the client. */
    public function __construct(Transport $transport)
    {
        parent::__construct($transport);
        $this->key = new AiKey($transport);
        $this->models = new AiModels($transport);
    }

    /**
     * Show what runs AI in each of your orgs, anything that stopped it, and
     * this month’s AI credit.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/ai#ai.status
     */
    public function status(array $params = [], array $options = []): Types\AiStatus
    {
        return Types\AiStatus::fromArray(Wire::object($this->callCommand('ai.status', $params, $options)));
    }

    /**
     * Run the org’s AI on Mailset’s key (mailset), its own key (own), or not
     * at all (off).
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it. Role: admin
     * or above.
     *
     * @param array{source: 'mailset'|'own'|'off'} $params
     *   - `source`: `mailset`: Mailset’s key. `own`: the org’s own key.
     *     `off`: no AI.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/ai#ai.source
     */
    public function source(array $params, array $options = []): Types\AiSettings
    {
        return Types\AiSettings::fromArray(Wire::object($this->callCommand('ai.source', $params, $options)));
    }

    /**
     * Summarize a conversation.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{id: string} $params
     *   - `id`: The conversation’s id.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/ai#ai.summarize
     */
    public function summarize(array $params, array $options = []): Types\AiSummary
    {
        return Types\AiSummary::fromArray(Wire::object($this->callCommand('ai.summarize', $params, $options)));
    }

    /**
     * Suggest short replies to a conversation. Nothing is sent.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{id: string} $params
     *   - `id`: The conversation’s id.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/ai#ai.replies
     */
    public function replies(array $params, array $options = []): Types\AiReplies
    {
        return Types\AiReplies::fromArray(Wire::object($this->callCommand('ai.replies', $params, $options)));
    }

    /**
     * Write a draft reply to a conversation. Nothing is sent.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{id: string, instructions?: string} $params
     *   - `id`: The conversation’s id.
     *   - `instructions`: What you want the reply to do, in your own words.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/ai#ai.draft
     */
    public function draft(array $params, array $options = []): Types\AiDraft
    {
        return Types\AiDraft::fromArray(Wire::object($this->callCommand('ai.draft', $params, $options)));
    }

    /**
     * Sort a conversation and check it for phishing, now.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{id: string} $params
     *   - `id`: The conversation’s id.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/ai#ai.triage
     */
    public function triage(array $params, array $options = []): Types\AiVerdict
    {
        return Types\AiVerdict::fromArray(Wire::object($this->callCommand('ai.triage', $params, $options)));
    }

    /**
     * Take a phishing warning off a conversation.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{id: string} $params
     *   - `id`: The conversation’s id.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/ai#ai.safe
     */
    public function safe(array $params, array $options = []): Types\AiSafeResult
    {
        return Types\AiSafeResult::fromArray(Wire::object($this->callCommand('ai.safe', $params, $options)));
    }

    /**
     * Turn a question into search operators.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{question: string} $params
     *   - `question`: What you’re looking for, in your own words. Up to 500
     *     characters.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/ai#ai.search
     */
    public function search(array $params, array $options = []): Types\AiSearch
    {
        return Types\AiSearch::fromArray(Wire::object($this->callCommand('ai.search', $params, $options)));
    }

    /**
     * Say why a conversation is in its tab.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{id: string} $params
     *   - `id`: The conversation’s id.
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/ai#ai.explain
     */
    public function explain(array $params, array $options = []): Types\TabExplained
    {
        return Types\TabExplained::fromArray(Wire::object($this->callCommand('ai.explain', $params, $options)));
    }

    /**
     * Show what sorted your mail and how much reached a model.
     *
     * Needs a MAILSET_TOKEN (an API token): no app key can run it.
     *
     * @param array{} $params
     * @param array{org?: string, approval?: string, timeout?: int|float} $options
     *   Per call: `org`, the org it's about for a person in several; `approval`,
     *   a passkey approval's id once approved; `timeout`, how long one try may
     *   take, in seconds.
     * @throws MailsetException When Mailset refuses it, or can't be reached.
     * @see https://mailset.app/docs/api/ai#ai.report
     */
    public function report(array $params = [], array $options = []): Types\AiReport
    {
        return Types\AiReport::fromArray(Wire::object($this->callCommand('ai.report', $params, $options)));
    }
}
