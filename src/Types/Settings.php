<?php

// Generated code. Don't edit.

declare(strict_types=1);

namespace Mailset\Types;

use Mailset\Internal\Wire;

/** Settings, as Mailset answers it. */
final class Settings implements \JsonSerializable
{
    public function __construct(
        /**
         * How tight lists are: `comfortable` or `compact`. When Mailset leaves
         * it out (a server from before it), it reads as "comfortable".
         */
        public readonly SettingsDensity|string $density,
        /**
         * How the inbox is cut up: `sections`, `tabs`, unread first (`unread`)
         * or starred first (`starred`). When Mailset leaves it out (a server
         * from before it), it reads as "sections".
         */
        public readonly SettingsInboxType|string $inboxType,
        /**
         * Which categories are tabs of their own. The rest fold into Updates.
         * `primary` always stays. When Mailset leaves it out (a server from
         * before it), it reads as
         * ["primary","updates","newsletters","promotions"].
         *
         * @var list<SettingsInboxTab|string>
         */
        public readonly array $inboxTabs,
        /**
         * Mailboxes kept out of All inboxes. A new mailbox is in until you say
         * otherwise. When Mailset leaves it out (a server from before it), it
         * reads as [].
         *
         * @var list<string>
         */
        public readonly array $allInboxesHidden,
        /**
         * Where an open conversation shows beside the list: `none`, `right` or
         * `below`. When Mailset leaves it out (a server from before it), it
         * reads as "none".
         */
        public readonly SettingsReadingPane|string $readingPane,
        /**
         * How times read: 24-hour (18:00) or 12-hour (6:00 PM). When Mailset
         * leaves it out (a server from before it), it reads as "24h".
         */
        public readonly SettingsTimeFormat|string $timeFormat,
        /**
         * Seconds mail waits before it leaves, so it can be taken back: 5, 10,
         * 20 or 30. When Mailset leaves it out (a server from before it), it
         * reads as 10.
         */
        public readonly int $undoSeconds,
        /**
         * On folds older messages in a conversation. Off opens them all. When
         * Mailset leaves it out (a server from before it), it reads as true.
         */
        public readonly bool $conversations,
        /**
         * Show a button that sends a reply and archives the conversation. When
         * Mailset leaves it out (a server from before it), it reads as true.
         */
        public readonly bool $sendArchive,
        /**
         * Remote images in mail: `ask` before showing them, or `always` show
         * them. When Mailset leaves it out (a server from before it), it reads
         * as "ask".
         */
        public readonly SettingsImages|string $images,
        /**
         * Senders whose mail shows in the colours it was sent in, never
         * recoloured for the dark theme: the message’s Original colours
         * switch, on the web and the iPhone. The newest go last. When Mailset
         * leaves it out (a server from before it), it reads as [].
         *
         * @var list<string>
         */
        public readonly array $originalColors,
        /**
         * Ask before Unsubscribe opens a sender’s own page in a new tab. When
         * Mailset leaves it out (a server from before it), it reads as true.
         */
        public readonly bool $leaveAsk,
        /**
         * Keyboard shortcuts on or off. When Mailset leaves it out (a server
         * from before it), it reads as true.
         */
        public readonly bool $shortcuts,
        /**
         * Which new mail notifies you: `all`, `important`, only mail from
         * `people`, or `none`. When Mailset leaves it out (a server from
         * before it), it reads as "important".
         */
        public readonly SettingsNotify|string $notify,
        /**
         * Mailboxes that notify differently, by address: `same` as `notify`,
         * `all` or `none`. When Mailset leaves it out (a server from before
         * it), it reads as {}.
         *
         * @var array<string, SettingsNotifyPerMailboxValue|string>
         */
        public readonly array $notifyPerMailbox,
        /**
         * What a notification shows: the sender and subject (`full`), only the
         * `sender`, or `none`. When Mailset leaves it out (a server from
         * before it), it reads as "sender".
         */
        public readonly SettingsPreview|string $preview,
        /**
         * Push notifications on or off. When Mailset leaves it out (a server
         * from before it), it reads as true.
         */
        public readonly bool $push,
        /**
         * Quiet hours: notifications from 22:00 to 07:00 are held, then arrive
         * as one. When Mailset leaves it out (a server from before it), it
         * reads as true.
         */
        public readonly bool $quiet,
        /**
         * A summary of new mail filed in your inbox: `off`, `daily` or
         * `weekly`. When Mailset leaves it out (a server from before it), it
         * reads as "off".
         */
        public readonly SettingsDigest|string $digest,
        /**
         * AI on your mail. Off, none of your mail goes to a model. When
         * Mailset leaves it out (a server from before it), it reads as true.
         */
        public readonly bool $ai,
        /**
         * Sort mail into tabs and flag what needs a reply. Off, there’s one
         * inbox. When Mailset leaves it out (a server from before it), it
         * reads as true.
         */
        public readonly bool $triage,
        /**
         * A short summary on long conversations. When Mailset leaves it out (a
         * server from before it), it reads as true.
         */
        public readonly bool $summaries,
        /**
         * Draft replies written for you. Nothing is sent without you. When
         * Mailset leaves it out (a server from before it), it reads as true.
         */
        public readonly bool $drafts,
        /**
         * Days without an answer before mail you sent comes back: 2, 3, 5 or
         * 7. 0 turns it off. When Mailset leaves it out (a server from before
         * it), it reads as 3.
         */
        public readonly int $followUps,
        /**
         * Warn about mail that looks forged. When Mailset leaves it out (a
         * server from before it), it reads as true.
         */
        public readonly bool $phishing,
        /**
         * The address a reply goes from: the one the mail reached
         * (`received`), or your `default` address. When Mailset leaves it out
         * (a server from before it), it reads as "received".
         */
        public readonly SettingsAliasReply|string $aliasReply,
        /**
         * Whether your vacation replies may go out. When Mailset leaves it out
         * (a server from before it), it reads as false.
         */
        public readonly bool $vacation,
        /**
         * Forwarding rules: allowed with a `passkey` check, or `never`. When
         * Mailset leaves it out (a server from before it), it reads as
         * "passkey".
         */
        public readonly SettingsForwarding|string $forwarding,
        /**
         * Whether AI runs on shared mailboxes. When Mailset leaves it out (a
         * server from before it), it reads as true.
         */
        public readonly bool $sharedAi,
        /**
         * How long a new sign-in lasts, in days: 30, 7 or 0.5 (12 hours). When
         * Mailset leaves it out (a server from before it), it reads as 30.
         */
        public readonly int $sessionDays,
    ) {
    }

    /**
     * Reads it from Mailset's JSON, decoded as arrays. An unknown field is
     * ignored and a missing optional one is null.
     *
     * @param array<array-key, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            density: isset($data['density']) ? Wire::enum(SettingsDensity::class, $data['density']) : Wire::enum(SettingsDensity::class, 'comfortable'),
            inboxType: isset($data['inboxType']) ? Wire::enum(SettingsInboxType::class, $data['inboxType']) : Wire::enum(SettingsInboxType::class, 'sections'),
            inboxTabs: isset($data['inboxTabs']) ? Wire::list($data['inboxTabs'], static fn (mixed $value) => Wire::enum(SettingsInboxTab::class, $value)) : Wire::list(['primary', 'updates', 'newsletters', 'promotions'], static fn (mixed $value) => Wire::enum(SettingsInboxTab::class, $value)),
            allInboxesHidden: isset($data['allInboxesHidden']) ? Wire::list($data['allInboxesHidden'], Wire::string(...)) : [],
            readingPane: isset($data['readingPane']) ? Wire::enum(SettingsReadingPane::class, $data['readingPane']) : Wire::enum(SettingsReadingPane::class, 'none'),
            timeFormat: isset($data['timeFormat']) ? Wire::enum(SettingsTimeFormat::class, $data['timeFormat']) : Wire::enum(SettingsTimeFormat::class, '24h'),
            undoSeconds: isset($data['undoSeconds']) ? Wire::int($data['undoSeconds']) : Wire::int(10),
            conversations: isset($data['conversations']) ? Wire::bool($data['conversations']) : Wire::bool(true),
            sendArchive: isset($data['sendArchive']) ? Wire::bool($data['sendArchive']) : Wire::bool(true),
            images: isset($data['images']) ? Wire::enum(SettingsImages::class, $data['images']) : Wire::enum(SettingsImages::class, 'ask'),
            originalColors: isset($data['originalColors']) ? Wire::list($data['originalColors'], Wire::string(...)) : [],
            leaveAsk: isset($data['leaveAsk']) ? Wire::bool($data['leaveAsk']) : Wire::bool(true),
            shortcuts: isset($data['shortcuts']) ? Wire::bool($data['shortcuts']) : Wire::bool(true),
            notify: isset($data['notify']) ? Wire::enum(SettingsNotify::class, $data['notify']) : Wire::enum(SettingsNotify::class, 'important'),
            notifyPerMailbox: isset($data['notifyPerMailbox']) ? Wire::map($data['notifyPerMailbox'], static fn (mixed $value) => Wire::enum(SettingsNotifyPerMailboxValue::class, $value)) : [],
            preview: isset($data['preview']) ? Wire::enum(SettingsPreview::class, $data['preview']) : Wire::enum(SettingsPreview::class, 'sender'),
            push: isset($data['push']) ? Wire::bool($data['push']) : Wire::bool(true),
            quiet: isset($data['quiet']) ? Wire::bool($data['quiet']) : Wire::bool(true),
            digest: isset($data['digest']) ? Wire::enum(SettingsDigest::class, $data['digest']) : Wire::enum(SettingsDigest::class, 'off'),
            ai: isset($data['ai']) ? Wire::bool($data['ai']) : Wire::bool(true),
            triage: isset($data['triage']) ? Wire::bool($data['triage']) : Wire::bool(true),
            summaries: isset($data['summaries']) ? Wire::bool($data['summaries']) : Wire::bool(true),
            drafts: isset($data['drafts']) ? Wire::bool($data['drafts']) : Wire::bool(true),
            followUps: isset($data['followUps']) ? Wire::int($data['followUps']) : Wire::int(3),
            phishing: isset($data['phishing']) ? Wire::bool($data['phishing']) : Wire::bool(true),
            aliasReply: isset($data['aliasReply']) ? Wire::enum(SettingsAliasReply::class, $data['aliasReply']) : Wire::enum(SettingsAliasReply::class, 'received'),
            vacation: isset($data['vacation']) ? Wire::bool($data['vacation']) : Wire::bool(false),
            forwarding: isset($data['forwarding']) ? Wire::enum(SettingsForwarding::class, $data['forwarding']) : Wire::enum(SettingsForwarding::class, 'passkey'),
            sharedAi: isset($data['sharedAi']) ? Wire::bool($data['sharedAi']) : Wire::bool(true),
            sessionDays: isset($data['sessionDays']) ? Wire::int($data['sessionDays']) : Wire::int(30),
        );
    }

    /**
     * The JSON Mailset sent, with its own field names: what `json_encode`
     * writes.
     */
    public function jsonSerialize(): object
    {
        $out = [
            'density' => $this->density,
            'inboxType' => $this->inboxType,
            'inboxTabs' => $this->inboxTabs,
            'allInboxesHidden' => $this->allInboxesHidden,
            'readingPane' => $this->readingPane,
            'timeFormat' => $this->timeFormat,
            'undoSeconds' => $this->undoSeconds,
            'conversations' => $this->conversations,
            'sendArchive' => $this->sendArchive,
            'images' => $this->images,
            'originalColors' => $this->originalColors,
            'leaveAsk' => $this->leaveAsk,
            'shortcuts' => $this->shortcuts,
            'notify' => $this->notify,
            'notifyPerMailbox' => Wire::mapOut($this->notifyPerMailbox),
            'preview' => $this->preview,
            'push' => $this->push,
            'quiet' => $this->quiet,
            'digest' => $this->digest,
            'ai' => $this->ai,
            'triage' => $this->triage,
            'summaries' => $this->summaries,
            'drafts' => $this->drafts,
            'followUps' => $this->followUps,
            'phishing' => $this->phishing,
            'aliasReply' => $this->aliasReply,
            'vacation' => $this->vacation,
            'forwarding' => $this->forwarding,
            'sharedAi' => $this->sharedAi,
            'sessionDays' => $this->sessionDays,
        ];

        return (object) $out;
    }

    /**
     * The answer as plain arrays, with the API's own field names.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Wire::toArray($this);
    }
}
