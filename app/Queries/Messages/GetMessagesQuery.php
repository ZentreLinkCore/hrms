<?php

namespace App\Queries\Messages;

use App\Queries\Query;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\AppOvertime;
use App\Models\AppLeave;
use App\Models\AppOfficialBusinessTrip;
use App\Models\AppChangeShift;
use App\Models\AppAdjustment;
use App\Actions\Messages\IsCurrentApproverAction;
use App\Actions\Messages\ResolveMentionsAction;
use App\Handlers\Approval\ProcessApprovalDecisionHandler;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class GetMessagesQuery extends Query
{
    public static function execute($params = [])
    {
        $user = Auth::user();
        if (!$user) {
            return [
                'messages' => [],
                'has_more' => false,
                'max_other_read_id' => 0,
            ];
        }

        $conversationId = $params['conversation_id'] ?? null;
        if (!$conversationId) {
            return [
                'messages' => [],
                'has_more' => false,
                'max_other_read_id' => 0,
            ];
        }

        // Retrieve the conversation and check membership / authorization
        $conversation = Conversation::visibleTo($user)->find($conversationId);

        if (!$conversation) {
            return [
                'messages' => [],
                'has_more' => false,
                'max_other_read_id' => 0,
            ];
        }

        // Fetch messages for the conversation (excluding deleted messages)
        $messagesQuery = Message::where('conversation_id', $conversation->id)
            ->visible()
            ->with(['sender', 'reactions.user:id,fname,lname', 'attachments', 'parent' => self::parentInConversation($conversation->id), 'parent.sender'])
            ->where(function ($threadQuery) {
                // A thread reply belongs to its thread, not the room. The one
                // exception is a reply whose author chose "Also send to
                // #channel", which appears in both places.
                $threadQuery->whereNull('reply_to_id')
                    ->orWhere('is_thread_broadcast', true);
            });

        $sinceId  = $params['since_id'] ?? null;
        $beforeId = $params['before_id'] ?? null;
        $aroundId = $params['around_id'] ?? null;
        $limit    = isset($params['limit']) && is_numeric($params['limit']) ? max(1, min(100, (int)$params['limit'])) : 25;

        $hasMore = false;

        $reactionUpdates = [];
        if ($sinceId !== null && is_numeric($sinceId)) {
            // Fetch newly arrived messages since the given message ID (for polling)
            $messages = $messagesQuery->where('id', '>', (int)$sinceId)
                ->orderBy('id', 'asc')
                ->limit(50)
                ->get();
            $hasMore = false;

            // Fetch reaction updates for existing messages in this conversation touched in the last 30s
            $recentlyUpdated = Message::where('conversation_id', $conversation->id)
                ->where('id', '<=', (int)$sinceId)
                ->where('updated_at', '>=', now()->subSeconds(30))
                ->with(['reactions.user'])
                ->limit(30)
                ->get();

            foreach ($recentlyUpdated as $updatedMsg) {
                $reactionUpdates[] = [
                    'message_id' => (int) $updatedMsg->id,
                    'reactions'  => \App\Handlers\Messages\ToggleReactionHandler::formatReactions($updatedMsg->reactions, (int)$user->id),
                ];
            }
        } elseif ($aroundId !== null && is_numeric($aroundId)) {
            // Fetch window of messages around a specific message / last-read cursor
            $targetId = (int) $aroundId;
            $half = max(1, (int) floor($limit / 2));

            // Messages before and including anchor (closest existing message <= targetId)
            $beforeBatch = (clone $messagesQuery)
                ->where('id', '<=', $targetId)
                ->orderBy('id', 'desc')
                ->limit($half + 1)
                ->get();

            // If targetId is smaller than all existing messages, grab from the beginning
            if ($beforeBatch->isEmpty()) {
                $beforeBatch = (clone $messagesQuery)
                    ->orderBy('id', 'asc')
                    ->limit($half)
                    ->get();
            }

            // Messages after anchor
            $afterBatch = (clone $messagesQuery)
                ->where('id', '>', $targetId)
                ->orderBy('id', 'asc')
                ->limit($limit - $beforeBatch->count() + 1)
                ->get();

            $combined = $beforeBatch->merge($afterBatch)->unique('id')->sortBy('id')->values();

            // Check if there are older messages than the oldest retrieved in this combined batch
            $oldestInBatch = $combined->first();
            if ($oldestInBatch) {
                $hasMore = (clone $messagesQuery)->where('id', '<', $oldestInBatch->id)->exists();
            } else {
                $hasMore = false;
            }

            $messages = $combined;
        } elseif ($beforeId !== null && is_numeric($beforeId)) {
            // Progressive load of older messages before the given message ID (scrolling up)
            $rawMessages = $messagesQuery->where('id', '<', (int)$beforeId)
                ->orderBy('id', 'desc')
                ->limit($limit + 1)
                ->get();

            if ($rawMessages->count() > $limit) {
                $hasMore = true;
                $messages = $rawMessages->take($limit)->reverse()->values();
            } else {
                $hasMore = false;
                $messages = $rawMessages->reverse()->values();
            }
        } else {
            // Initial batch load: latest messages up to limit
            $rawMessages = $messagesQuery->orderBy('id', 'desc')
                ->limit($limit + 1)
                ->get();

            if ($rawMessages->count() > $limit) {
                $hasMore = true;
                $messages = $rawMessages->take($limit)->reverse()->values();
            } else {
                $hasMore = false;
                $messages = $rawMessages->reverse()->values();
            }
        }

        // Get max last_read_message_id for OTHER members of this conversation
        $maxOtherReadId = self::maxOtherReadId((int) $conversation->id, (int) $user->id);

        // Current authenticated user's last_read_message_id
        $userLastReadId = (int) \Illuminate\Support\Facades\Cache::remember("last_read_{$conversation->id}_{$user->id}", 86400, function () use ($conversation, $user) {
            $member = \Illuminate\Support\Facades\DB::table('conversation_members')
                ->where('conversation_id', $conversation->id)
                ->where('account_id', $user->id)
                ->first();
            return $member ? (int) $member->last_read_message_id : 0;
        });

        // Reply counts for the roots in this batch, so the UI can show the
        // "N replies" affordance without a second round trip.
        $threadStats = self::threadStatsFor($messages->pluck('id')->all(), (int) $conversation->id);

        // What the page's cards and links need, read once for the whole page (never once per message).
        $page = self::pageContextFor($messages, $user);

        $formattedMessages = $messages->map(function ($msg) use ($user, $maxOtherReadId, $threadStats, $conversation, $page) {
            return self::formatMessage($msg, $user, $maxOtherReadId, $threadStats[$msg->id] ?? null, $conversation, $page);
        })->all();

        // A poll that brought nothing new carries no receipts: the list is only for placing readers under
        // messages the client is about to show, and a quiet poll has none (a `since_id` request is
        // answered again on every foreground and reconnect).
        $quietPoll = $sinceId !== null && is_numeric($sinceId) && $messages->isEmpty();

        return [
            'messages'          => $formattedMessages,
            'has_more'          => $hasMore,
            'max_other_read_id' => $maxOtherReadId,
            'user_last_read_id' => $userLastReadId,
            'reaction_updates'  => $reactionUpdates,
            'read_receipts'     => $quietPoll ? [] : self::readReceiptsFor((int) $conversation->id, (int) $user->id),
        ];
    }

    /**
     * The highest position any OTHER member of the conversation has read to: a message of the viewer's is
     * "read" once it is at or below it.
     */
    public static function maxOtherReadId(int $conversationId, int $viewerId): int
    {
        return (int) \Illuminate\Support\Facades\DB::table('conversation_members')
            ->where('conversation_id', $conversationId)
            ->where('account_id', '!=', $viewerId)
            ->max('last_read_message_id');
    }

    /**
     * The `parent` constraint every list uses: a reply's parent must be a message of the same conversation.
     * Rows stored before the send path checked this may point anywhere, and the parent's text, sender and
     * thread statistics would otherwise be shown to the readers of the OTHER conversation.
     */
    public static function parentInConversation(int $conversationId): \Closure
    {
        return fn ($query) => $query->where('conversation_id', $conversationId);
    }

    /**
     * Reply count and last-reply time for each of the given root message ids.
     *
     * Only replies of $conversationId count: a row of another conversation whose `reply_to_id` points here
     * (legacy data) must not add its author, time or count to this thread.
     *
     * @param  array<int>  $rootIds
     * @return array<int, object>  keyed by root message id
     */
    public static function threadStatsFor(array $rootIds, int $conversationId): array
    {
        if (empty($rootIds)) {
            return [];
        }

        $directReplies = Message::where('conversation_id', $conversationId)
            ->whereIn('reply_to_id', $rootIds)
            ->visible()
            ->with(['sender:id,fname,lname,pic'])
            ->select('id', 'reply_to_id', 'sender_id', 'created_at')
            ->orderBy('id', 'asc')
            ->get();

        if ($directReplies->isEmpty()) {
            return [];
        }

        $replyToRoot = [];
        $rootStats = [];
        foreach ($rootIds as $rId) {
            $rootStats[$rId] = (object)[
                'reply_to_id' => $rId,
                'reply_count' => 0,
                'last_reply_at' => null,
                'last_reply_user' => null,
                'last_reply_avatar' => null,
                'participants' => [],
            ];
        }

        foreach ($directReplies as $rep) {
            $rId = (int)$rep->reply_to_id;
            $replyToRoot[$rep->id] = $rId;
            $rootStats[$rId]->reply_count++;
            if (!$rootStats[$rId]->last_reply_at || $rep->created_at > $rootStats[$rId]->last_reply_at) {
                $rootStats[$rId]->last_reply_at = $rep->created_at;
                $rootStats[$rId]->last_reply_user = $rep->sender ? ($rep->sender->fname . ' ' . $rep->sender->lname) : null;
                $rootStats[$rId]->last_reply_avatar = $rep->sender ? self::resolveAvatarUrl($rep->sender->pic) : null;
            }
            if ($rep->sender) {
                $sId = (int)$rep->sender->id;
                if (!isset($rootStats[$rId]->participants[$sId])) {
                    $rootStats[$rId]->participants[$sId] = [
                        'id' => $sId,
                        'name' => $rep->sender->fname . ' ' . $rep->sender->lname,
                        'avatar' => self::resolveAvatarUrl($rep->sender->pic),
                    ];
                }
            }
        }

        $subReplies = !empty($replyToRoot)
            ? Message::where('conversation_id', $conversationId)
                ->whereIn('reply_to_id', array_keys($replyToRoot))
                ->visible()
                ->with(['sender:id,fname,lname,pic'])
                ->select('id', 'reply_to_id', 'sender_id', 'created_at')
                ->orderBy('id', 'asc')
                ->get()
            : collect();

        foreach ($subReplies as $subRep) {
            $parentRepId = (int)$subRep->reply_to_id;
            $rId = $replyToRoot[$parentRepId] ?? null;
            if ($rId && isset($rootStats[$rId])) {
                $rootStats[$rId]->reply_count++;
                if (!$rootStats[$rId]->last_reply_at || $subRep->created_at > $rootStats[$rId]->last_reply_at) {
                    $rootStats[$rId]->last_reply_at = $subRep->created_at;
                    $rootStats[$rId]->last_reply_user = $subRep->sender ? ($subRep->sender->fname . ' ' . $subRep->sender->lname) : null;
                    $rootStats[$rId]->last_reply_avatar = $subRep->sender ? self::resolveAvatarUrl($subRep->sender->pic) : null;
                }
                if ($subRep->sender) {
                    $sId = (int)$subRep->sender->id;
                    if (!isset($rootStats[$rId]->participants[$sId])) {
                        $rootStats[$rId]->participants[$sId] = [
                            'id' => $sId,
                            'name' => $subRep->sender->fname . ' ' . $subRep->sender->lname,
                            'avatar' => self::resolveAvatarUrl($subRep->sender->pic),
                        ];
                    }
                }
            }
        }

        foreach ($rootStats as $stat) {
            $stat->participants = array_values($stat->participants);
        }

        return $rootStats;
    }

    /** The most readers one `read_receipts` list carries (see readReceiptsFor). */
    public const MAX_READ_RECEIPTS = 50;

    /**
     * Read positions of everyone else in the conversation, for Messenger-style seen
     * avatars: the client puts each reader on the latest loaded message whose id is
     * <= their last_read_message_id, so one list serves the whole page - no per-message
     * lookups. Only active accounts that are members are listed, never the viewer, and
     * no one who has not read anything yet.
     *
     * The list is bounded: at most MAX_READ_RECEIPTS readers, the ones furthest along first (highest
     * position, then most recently seen), so a channel with 1,500 readers sends about 10 KB instead of 300 KB
     * on every page and poll. The readers dropped are the ones whose avatars would sit furthest up the history.
     * (The long-press "Seen by" list is not capped: see seenByFor.)
     *
     * With $threadRootId, positions are that thread's own read positions (kept in the
     * cache by markThreadAsRead), not the conversation's.
     *
     * @return array<int, array{id:int, name:string, avatar:?string, last_read_message_id:int, seen_at:?string}>
     */
    public static function readReceiptsFor(int $conversationId, int $viewerId, ?int $threadRootId = null): array
    {
        return self::readerPositions($conversationId, $viewerId, $threadRootId, self::MAX_READ_RECEIPTS);
    }

    /**
     * Every reader's position, furthest first, up to $limit readers (null = all of them).
     *
     * @return array<int, array{id:int, name:string, avatar:?string, last_read_message_id:int, seen_at:?string, seen_time:?string}>
     */
    private static function readerPositions(int $conversationId, int $viewerId, ?int $threadRootId, ?int $limit): array
    {
        $query = \Illuminate\Support\Facades\DB::table('conversation_members')
            ->join('accounts', 'accounts.id', '=', 'conversation_members.account_id')
            ->where('conversation_members.conversation_id', $conversationId)
            ->where('conversation_members.account_id', '!=', $viewerId)
            ->where('accounts.status', 1)
            ->select([
                'conversation_members.account_id as id',
                'conversation_members.last_read_message_id',
                'conversation_members.updated_at',
                'accounts.fname',
                'accounts.lname',
                'accounts.pic',
            ]);

        if ($threadRootId === null) {
            // The conversation's own positions are in the table: order and cut there, so a big channel never
            // hands thousands of rows to PHP.
            $query->where('conversation_members.last_read_message_id', '>', 0)
                ->orderByDesc('conversation_members.last_read_message_id')
                ->orderByDesc('conversation_members.updated_at')
                ->orderBy('conversation_members.account_id');
            if ($limit !== null) {
                $query->limit($limit);
            }
        }
        $members = $query->get();

        $threadPositions = [];
        if ($threadRootId !== null && $members->isNotEmpty()) {
            $threadPositions = \Illuminate\Support\Facades\Cache::many(
                $members->map(fn ($m) => self::threadReadCacheKey($threadRootId, (int) $m->id))->all()
            );
        }

        $receipts = [];
        foreach ($members as $m) {
            $lastReadId = $threadRootId !== null
                ? (int) ($threadPositions[self::threadReadCacheKey($threadRootId, (int) $m->id)] ?? 0)
                : (int) ($m->last_read_message_id ?? 0);
            if ($lastReadId <= 0) {
                continue;
            }

            $receipts[] = [
                'id'                   => (int) $m->id,
                'name'                 => trim("{$m->fname} {$m->lname}"),
                'avatar'               => self::resolveAvatarUrl($m->pic),
                'last_read_message_id' => $lastReadId,
                'seen_at'              => ($threadRootId === null && $m->updated_at)
                    ? Carbon::parse($m->updated_at)->toIso8601String()
                    : null,
                'seen_time'            => ($threadRootId === null && $m->updated_at)
                    ? Carbon::parse($m->updated_at)->format('g:i A')
                    : null,
            ];
        }

        if ($threadRootId !== null) {
            // Thread positions live in the cache, so they are ordered and cut here.
            usort($receipts, fn ($a, $b) => $b['last_read_message_id'] <=> $a['last_read_message_id']);
            if ($limit !== null) {
                $receipts = array_slice($receipts, 0, $limit);
            }
        }

        return $receipts;
    }

    /**
     * The long-press "Seen by" list for one message: everyone but the viewer and the
     * message's sender whose read position is at or past it. Same source and rules as
     * readReceiptsFor() but without its cap (it is asked for one message at a time, on demand), so on the
     * newest message it lists every reader, including those whose avatar the capped list left out. With
     * $threadRootId, the thread's own positions are used.
     *
     * @return array<int, array>  most recently seen first
     */
    public static function seenByFor(int $conversationId, int $viewerId, int $messageId, int $senderId, ?int $threadRootId = null): array
    {
        $readers = array_values(array_filter(
            self::readerPositions($conversationId, $viewerId, $threadRootId, null),
            fn ($r) => $r['id'] !== $senderId && $r['last_read_message_id'] >= $messageId
        ));
        if (!$readers) {
            return [];
        }

        // Job title / unit for the list rows; the view is optional in some setups.
        $details = collect();
        try {
            $details = \Illuminate\Support\Facades\DB::table('vw_accounts_details')
                ->whereIn('id', array_column($readers, 'id'))
                ->get(['id', 'position', 'unit'])
                ->keyBy('id');
        } catch (\Throwable $e) {
            $details = collect();
        }

        foreach ($readers as &$reader) {
            $detail = $details->get($reader['id']);
            $reader['job_title'] = $detail->position ?? null;
            $reader['department'] = $detail->unit ?? null;
        }
        unset($reader);

        usort($readers, fn ($a, $b) => strcmp((string) ($b['seen_at'] ?? ''), (string) ($a['seen_at'] ?? '')));

        return $readers;
    }

    /** Cache key of one user's read position inside a thread (see markThreadAsRead). */
    public static function threadReadCacheKey(int $threadRootId, int $accountId): string
    {
        return "thread_last_read_{$threadRootId}_{$accountId}";
    }

    /** The file names the profile uploader falls back to when an account has no photo of its own. */
    private const DEFAULT_AVATARS = ['default.webp', 'default.png', 'default.jpg'];

    /**
     * The URL of an account's photo, or null when it has none. Only the known default images stand for "no
     * photo", recognised by their file name (the last path segment, exactly): a photo is never hidden because
     * its name or host merely contains a word such as "mock" or "placeholder".
     */
    public static function resolveAvatarUrl(?string $pic): ?string
    {
        if (empty($pic)) {
            return null;
        }
        $trimmed = trim($pic);
        $path = parse_url($trimmed, PHP_URL_PATH);
        $fileName = strtolower(basename(is_string($path) && $path !== '' ? $path : $trimmed));
        if (in_array($fileName, self::DEFAULT_AVATARS, true)) {
            return null;
        }
        return str_starts_with($trimmed, 'http') ? $trimmed : asset('assets/images/profile/' . $trimmed);
    }

    /**
     * Shape one message for the API.
     *
     * Shared by the conversation list and the thread-replies list so the two
     * cannot drift apart — a reply must look identical whether it is read in
     * the room or inside its thread.
     *
     * @param  object|null  $threadStat  row from threadStatsFor(), when this
     *                                   message is a thread root
     * @param  Conversation|null  $conversation  the conversation the caller already loaded, so
     *                                   mention resolution does not reload it for each message of a page
     * @param  array|null  $page         from pageContextFor(): the HR cards and the link targets of the
     *                                   whole page, read once. Without it each message looks its own up.
     */
    public static function formatMessage($msg, $user, int $maxOtherReadId, $threadStat = null, ?Conversation $conversation = null, ?array $page = null): array
    {
        // Format reactions using canonical handler helper (ensures REST and real-time shapes match identically)
        $reactionsGrouped = \App\Handlers\Messages\ToggleReactionHandler::formatReactions($msg->reactions, (int)$user->id);

        // Format time (clean 12h format for message bubbles)
        $timeStr = $msg->created_at ? $msg->created_at->format('g:i A') : '';

        $isSentByMe = (int)$msg->sender_id === (int)$user->id;
        $isRead = $isSentByMe ? ($maxOtherReadId >= $msg->id) : true;
        $isDeleted = (bool) ($msg->is_deleted || $msg->text === 'This message was deleted.' || $msg->text === 'You deleted this message');
        $displayText = $isDeleted ? ($isSentByMe ? 'You deleted this message' : 'This message was deleted') : $msg->text;
        $isEdited = !$isDeleted && (bool) $msg->is_edited;

        $threadRootId = null;
        if ($msg->reply_to_id) {
            if ($msg->parent && $msg->parent->reply_to_id) {
                $threadRootId = (int) $msg->parent->reply_to_id;
            } else {
                $threadRootId = (int) $msg->reply_to_id;
            }
        }

        // The linked HR card, with whether THIS viewer may decide it (the app hides Approve / Decline otherwise).
        $linkedTicket = null;
        if (!$isDeleted && $msg->linked_ticket_id) {
            if ($page !== null) {
                $application = $page['applications'][self::docnumberKey($msg->linked_ticket_id)] ?? null;
            } else {
                try {
                    $application = ProcessApprovalDecisionHandler::findByDocnumber((string) $msg->linked_ticket_id);
                } catch (\Throwable $e) {
                    $application = null; // an application nobody can be shown is shown no details
                }
            }
            $linkedTicket = self::buildLinkedTicketPayload($msg, $application, $page !== null);
        }
        if ($linkedTicket !== null) {
            $canDecide = self::viewerCanDecide($msg, $user, $linkedTicket, $application);
            $linkedTicket['can_approve'] = $canDecide;
            $linkedTicket['canApprove'] = $canDecide;
        }

        // Mentions for THIS viewer. What was resolved at send time is stored with the message (`[]` when the
        // text held nothing to resolve) and is only formatted here; only a row stored before that (null) is
        // resolved again, and only when its text can hold a mention at all (@ # :// 💬).
        $viewerMentions = [];
        if (!$msg->is_deleted) {
            $links = $page['links'] ?? null;
            $rawMentions = $msg->mentions;
            if ($rawMentions === null && !empty($msg->text) && preg_match('/[@#]|:\/\/|💬/u', $msg->text)) {
                $rawMentions = ResolveMentionsAction::execute([
                    'mentions'        => $rawMentions,
                    'text'            => $msg->text,
                    'conversation_id' => $conversation ?? $msg->conversation_id,
                    'lookups'         => $links,
                ]);
            }
            $viewerMentions = !empty($rawMentions) ? ResolveMentionsAction::formatForViewer($rawMentions, (int)$user->id, $links) : [];
        }

        return [
            'id' => $msg->id,
            // Public id for "Copy Message Link" (see ResolveMessageLinkQuery)
            'uuid' => $msg->uuid,
            'text' => $displayText,
            'isSent' => $isSentByMe,
            'isDeleted' => $isDeleted,
            'sender' => $isSentByMe ? 'You' : ($msg->sender ? ($msg->sender->fname . ' ' . $msg->sender->lname) : 'Colleague'),
            'senderId' => $msg->sender_id,
            'senderAvatar' => $msg->sender ? self::resolveAvatarUrl($msg->sender->pic) : null,
            'time' => $timeStr,
            'created_at' => $msg->created_at ? $msg->created_at->toIso8601String() : null,
            'edited' => $isEdited,
            'read' => $isRead,
            'reply_to_id' => $msg->reply_to_id ? (int) $msg->reply_to_id : null,
            'replyTo' => $isDeleted ? null : ($msg->parent ? [
                'id' => $msg->parent->id,
                'text' => self::stripCodeBlocks($msg->parent->text),
                'sender' => (int)$msg->parent->sender_id === (int)$user->id ? 'You' : ($msg->parent->sender ? ($msg->parent->sender->fname . ' ' . $msg->parent->sender->lname) : 'Colleague'),
                'senderAvatar' => $msg->parent->sender ? self::resolveAvatarUrl($msg->parent->sender->pic) : null,
            ] : null),
            // True when the parent message is itself a thread root (has no reply_to_id).
            // Used by the frontend to distinguish Case 1 (direct reply to root, show quote)
            // from Case 2/3 (sub-message reply inside a thread, show "Reply in thread" label).
            'replyToIsRoot' => $msg->parent ? is_null($msg->parent->reply_to_id) : null,
            'reactions' => $isDeleted ? [] : $reactionsGrouped,
            'attachments' => $isDeleted ? [] : self::formatAttachments($msg->attachments),
            'linkedTicket' => $linkedTicket,
            'linked_ticket' => $linkedTicket,

            // Mention targets resolved authoritatively for the viewing user (once, above)
            'mentions' => $viewerMentions,
            'isUserTargeted' => collect($viewerMentions)->contains('is_targeted', true),

            // System Event Metadata (Slack-style channel and membership events)
            'system_event'          => $msg->system_event ?? null,
            // Only a row written by RecordSystemEventAction is a system event: what a person typed
            // ("I left #general early") is never one, whatever words it contains.
            'isSystemEvent'         => !empty($msg->system_event),

            // Thread metadata. threadCount drives the "N replies" affordance;
            // it is 0 for a message nobody has replied to.
            'threadCount'           => $threadStat ? (int) $threadStat->reply_count : 0,
            'threadLastReplyAt'     => $threadStat && $threadStat->last_reply_at
                ? Carbon::parse($threadStat->last_reply_at)->toIso8601String()
                : null,
            'threadLastReplyUser'   => $threadStat->last_reply_user ?? null,
            'threadLastReplyAvatar' => self::resolveAvatarUrl($threadStat->last_reply_avatar ?? null),
            'threadParticipants'    => $threadStat->participants ?? [],
            'threadRootId'          => $threadRootId,
            'isThreadBroadcast'     => (bool) ($msg->is_thread_broadcast ?? false),

            // Pinned message status (shared across all users in the conversation)
            'is_pinned'             => (bool) ($msg->is_pinned ?? false),
            'isPinned'              => (bool) ($msg->is_pinned ?? false),
            'pinnedAt'              => $msg->pinned_at ? (is_string($msg->pinned_at) ? $msg->pinned_at : Carbon::parse($msg->pinned_at)->toIso8601String()) : null,
            'pinnedBy'              => $msg->pinned_by ? (int) $msg->pinned_by : null,
        ];
    }

    /**
     * The attachment shape every message payload uses (lists, threads, pinned, and the
     * send response in SendMessageHandler). width/height are the media's display size,
     * null for files and older uploads.
     *
     * @param  iterable  $attachments  MessageAttachment models
     */
    public static function formatAttachments($attachments): array
    {
        return collect($attachments)->map(function ($att) {
            return [
                'id'     => $att->id,
                'name'   => $att->name,
                'size'   => $att->size,
                'type'   => $att->type,
                'path'   => $att->path,
                'url'    => $att->path ? (str_starts_with($att->path, 'http') ? $att->path : asset($att->path)) : null,
                'width'  => $att->width,
                'height' => $att->height,
            ];
        })->all();
    }

    /**
     * Whether this viewer may approve or decline the application a pending card links to. The sender
     * never can, and a card that is already decided has nothing left to decide.
     */
    private static function viewerCanDecide($msg, $viewer, array $ticket, $application): bool
    {
        if ((int) $msg->sender_id === (int) $viewer->id) {
            return false;
        }
        if (!str_contains(strtolower((string) ($ticket['status'] ?? 'pending')), 'pending')) {
            return false;
        }

        try {
            return $application !== null
                && IsCurrentApproverAction::execute(['application' => $application, 'account_id' => (int) $viewer->id]);
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * @param  bool  $preloaded  $application came from pageContextFor() and carries the columns of its
     *                           details, so they are read from it instead of looked up again
     */
    protected static function buildLinkedTicketPayload($msg, $application = null, bool $preloaded = false): array
    {
        // The details of an application are read only for a card its OWNER sent. The application is found
        // from a document number the sender chose, so for anyone else's card (or a row stored before that
        // was checked) only the card's own id, type, title and status are returned.
        if ($application === null || (int) $application->idacct !== (int) $msg->sender_id) {
            return [
                'id'          => $msg->linked_ticket_id,
                'type'        => $msg->linked_ticket_type ?: 'general',
                'title'       => $msg->linked_ticket_title ?: 'Application Request',
                'status'      => $msg->linked_ticket_status ?: 'Pending',
                'statusColor' => $msg->linked_ticket_status_color ?: 'warning',
            ];
        }

        $resolvedApp = $preloaded
            ? self::detailsForApplication($application)
            : self::resolveApplicationDetails($msg->linked_ticket_id, self::typeHintFor($application));
        $existingData = is_array($msg->linked_ticket_data ?? null)
            ? $msg->linked_ticket_data
            : (is_string($msg->linked_ticket_data ?? null) ? json_decode($msg->linked_ticket_data, true) : []);
        if (!is_array($existingData)) {
            $existingData = [];
        }

        $merged = array_merge(
            $resolvedApp,
            $existingData,
            [
                'id'          => $msg->linked_ticket_id,
                'type'        => $msg->linked_ticket_type ?: ($resolvedApp['type'] ?? 'general'),
                'title'       => $msg->linked_ticket_title ?: ($resolvedApp['title'] ?? 'Application Request'),
                'status'      => $msg->linked_ticket_status ?: ($existingData['status'] ?? 'Pending'),
                'statusColor' => $msg->linked_ticket_status_color ?: ($existingData['statusColor'] ?? 'warning'),
            ]
        );

        // Always ensure true remarks and date from the real application table take precedence
        if (!empty($resolvedApp['remarks'])) {
            $merged['remarks'] = $resolvedApp['remarks'];
        }
        if (!empty($resolvedApp['date'])) {
            $merged['date'] = $resolvedApp['date'];
        }
        if (!empty($resolvedApp['plannedHours'])) {
            $merged['plannedHours'] = $resolvedApp['plannedHours'];
            $merged['totalHours'] = $resolvedApp['totalHours'] ?? $resolvedApp['plannedHours'];
        }

        return $merged;
    }

    /** The word resolveApplicationDetails() needs to pick this application's table (not the card's display type). */
    public static function typeHintFor($application): string
    {
        return [
            'ot' => 'overtime', 'leave' => 'leave', 'obt' => 'obt', 'cs' => 'shift', 'aa' => 'adjustment',
        ][ProcessApprovalDecisionHandler::aliasFor($application) ?? ''] ?? '';
    }

    /** Leave applications with their leave type: the query resolveApplicationDetails() and applicationsFor() share. */
    private static function leaveWithTypeQuery()
    {
        return AppLeave::leftJoin('leaves', 'app_leave.idleave', '=', 'leaves.id')
            ->select('app_leave.*', 'leaves.type as leave_type_name', 'leaves.alias as leave_alias');
    }

    /** Change-shift applications with the old and new shift: the query resolveApplicationDetails() and applicationsFor() share. */
    private static function changeShiftWithShiftsQuery()
    {
        return AppChangeShift::leftJoin('shift as new_shift', 'app_shift.newshiftid', '=', 'new_shift.id')
            ->leftJoin('shift as old_shift', 'app_shift.oldshiftid', '=', 'old_shift.id')
            ->select(
                'app_shift.*',
                'new_shift.type as new_shift_type',
                'new_shift.stime as new_shift_stime',
                'new_shift.ftime as new_shift_ftime',
                'old_shift.type as old_shift_type',
                'old_shift.stime as old_shift_stime',
                'old_shift.ftime as old_shift_ftime'
            );
    }

    /** A document number compared the way the database compares it (case and trailing spaces ignored). */
    private static function docnumberKey($docnumber): string
    {
        return strtolower(rtrim((string) $docnumber));
    }

    /**
     * The applications the cards of a page link to, found with one query per application table (at most five
     * for the whole page, however many cards it holds) in the order ProcessApprovalDecisionHandler::
     * findByDocnumber() tries them: the first table holding a document number wins.
     *
     * @return array<string, \Illuminate\Database\Eloquent\Model>  keyed by docnumberKey()
     */
    private static function applicationsFor($messages): array
    {
        $remaining = [];
        foreach ($messages as $msg) {
            $isDeleted = $msg->is_deleted || $msg->text === 'This message was deleted.' || $msg->text === 'You deleted this message';
            if ($msg->linked_ticket_id && !$isDeleted) {
                $remaining[self::docnumberKey($msg->linked_ticket_id)] = (string) $msg->linked_ticket_id;
            }
        }

        $loaders = [
            fn (array $docs) => AppOvertime::whereIn('docnumber', $docs)->get(),
            fn (array $docs) => self::leaveWithTypeQuery()->whereIn('app_leave.docnumber', $docs)->get(),
            fn (array $docs) => AppOfficialBusinessTrip::whereIn('docnumber', $docs)->get(),
            fn (array $docs) => self::changeShiftWithShiftsQuery()->whereIn('app_shift.docnumber', $docs)->get(),
            fn (array $docs) => AppAdjustment::whereIn('docnumber', $docs)->get(),
        ];

        $found = [];
        foreach ($loaders as $load) {
            if (!$remaining) {
                break;
            }
            try {
                $rows = $load(array_values($remaining));
            } catch (\Throwable $e) {
                continue; // an application table that cannot be read shows no card details
            }
            foreach ($rows as $row) {
                $key = self::docnumberKey($row->getRawOriginal('docnumber'));
                if (isset($remaining[$key])) {
                    $found[$key] = $row;
                    unset($remaining[$key]);
                }
            }
        }

        return $found;
    }

    /**
     * What a whole page needs besides its own rows, read once: the applications its HR cards link to, and the
     * channels, messages and authors its link mentions point at. Pass the result to formatMessage() for every
     * message of the page.
     *
     * @return array{applications: array, links: array}
     */
    public static function pageContextFor($messages, $viewer): array
    {
        $mentionLists = [];
        foreach ($messages as $msg) {
            if (!$msg->is_deleted && !empty($msg->mentions)) {
                $mentionLists[] = $msg->mentions;
            }
        }

        return [
            'applications' => self::applicationsFor($messages),
            'links'        => ResolveMentionsAction::linkLookupsFor($mentionLists, $viewer),
        ];
    }

    /** The card details of an application that was loaded by applicationsFor() (it carries its joined columns). */
    private static function detailsForApplication($application): array
    {
        return match (ProcessApprovalDecisionHandler::aliasFor($application)) {
            'ot'    => self::overtimeDetails($application),
            'leave' => self::leaveDetails($application),
            'obt'   => self::tripDetails($application),
            'cs'    => self::changeShiftDetails($application),
            'aa'    => self::adjustmentDetails($application),
            default => [],
        };
    }

    private static function overtimeDetails($ot): array
    {
        $planhrs = $ot->planhrs ?? $ot->hrs;
        $hrsStr = $planhrs ? "{$planhrs} hrs" : null;
        return [
            'id'           => $ot->docnumber,
            'type'         => 'overtime',
            'title'        => 'Overtime Request',
            'remarks'      => $ot->remarks,
            'date'         => $ot->date_from ? ('Date: ' . date('Y-m-d', strtotime($ot->date_from))) : ($ot->date ? "Date: {$ot->date}" : null),
            'effectiveDate'=> $ot->date_from ? date('Y-m-d', strtotime($ot->date_from)) : $ot->date,
            'startTime'    => $ot->stime ? date('h:i A', strtotime($ot->stime)) : null,
            'endTime'      => $ot->etime ? date('h:i A', strtotime($ot->etime)) : null,
            'plannedHours' => $hrsStr,
            'totalHours'   => $hrsStr,
        ];
    }

    private static function leaveDetails($lv): array
    {
        $leaveTypeStr = $lv->leave_type_name ?: ($lv->leave_alias ? "{$lv->leave_alias} Leave" : 'Leave Application');
        if ($lv->leave_alias && $lv->leave_type_name && !str_contains(strtolower($lv->leave_type_name), strtolower($lv->leave_alias))) {
            $leaveTypeStr = "{$lv->leave_type_name} ({$lv->leave_alias})";
        }
        return [
            'id'           => $lv->docnumber,
            'type'         => 'leave',
            'title'        => $leaveTypeStr,
            'leaveType'    => $leaveTypeStr,
            'remarks'      => $lv->remarks,
            'date'         => $lv->date ? "Date: " . date('Y-m-d', strtotime($lv->date)) : null,
            'effectiveDate'=> $lv->date ? date('Y-m-d', strtotime($lv->date)) : null,
            'totalHours'   => $lv->hrs ? "{$lv->hrs} hrs" : '8 hrs',
        ];
    }

    private static function tripDetails($obt): array
    {
        return [
            'id'           => $obt->docnumber,
            'type'         => 'obt',
            'title'        => 'Official Business Trip',
            'tripType'     => $obt->obt_type ?? 'Client Meeting',
            'remarks'      => $obt->remarks,
            'date'         => $obt->date ? "Date: " . date('Y-m-d', strtotime($obt->date)) : null,
            'effectiveDate'=> $obt->date ? date('Y-m-d', strtotime($obt->date)) : null,
            'startTime'    => $obt->stime ? date('h:i A', strtotime($obt->stime)) : null,
            'endTime'      => $obt->etime ? date('h:i A', strtotime($obt->etime)) : null,
            'totalHours'   => $obt->hrs ? "{$obt->hrs} hrs" : '8 hrs',
        ];
    }

    private static function changeShiftDetails($cs): array
    {
        $formatShiftStr = function ($stype, $stime, $ftime) {
            if (!$stype && !$stime) return 'Regular Shift (8:00 AM - 5:00 PM)';
            $timeStr = ($stime && $ftime) ? ' (' . date('g:i A', strtotime($stime)) . ' - ' . date('g:i A', strtotime($ftime)) . ')' : '';
            return ($stype ?: 'Custom Shift') . $timeStr;
        };
        return [
            'id'           => $cs->docnumber,
            'type'         => 'attendance',
            'title'        => 'Change Shift Request',
            'remarks'      => $cs->remarks,
            'date'         => $cs->date ? "Date: " . date('Y-m-d', strtotime($cs->date)) : null,
            'effectiveDate'=> $cs->date ? date('Y-m-d', strtotime($cs->date)) : null,
            'oldShift'     => $formatShiftStr($cs->old_shift_type, $cs->old_shift_stime, $cs->old_shift_ftime),
            'newShift'     => $formatShiftStr($cs->new_shift_type, $cs->new_shift_stime, $cs->new_shift_ftime),
        ];
    }

    private static function adjustmentDetails($aa): array
    {
        return [
            'id'           => $aa->docnumber,
            'type'         => 'attendance',
            'title'        => 'Attendance Adjustment',
            'remarks'      => $aa->remarks,
            'date'         => $aa->date ? "Date: " . date('Y-m-d', strtotime($aa->date)) : null,
            'effectiveDate'=> $aa->date ? date('Y-m-d', strtotime($aa->date)) : null,
            'timeIn'       => $aa->stime ? date('h:i A', strtotime($aa->stime)) : null,
            'timeOut'      => $aa->etime ? date('h:i A', strtotime($aa->etime)) : null,
        ];
    }

    public static function resolveApplicationDetails(?string $docnumber, ?string $type = null): array
    {
        if (empty($docnumber)) {
            return [];
        }

        $idUpper = strtoupper(trim($docnumber));
        $typeLower = strtolower(trim((string)$type));

        // 1. Overtime (starts with OT or type ot/overtime)
        if (str_starts_with($idUpper, 'OT') || str_contains($typeLower, 'ot') || str_contains($typeLower, 'overtime')) {
            $ot = AppOvertime::where('docnumber', $docnumber)->first();
            if ($ot) {
                return self::overtimeDetails($ot);
            }
        }

        // 2. Leave (starts with LV or type leave)
        if (str_starts_with($idUpper, 'LV') || str_contains($typeLower, 'leave')) {
            $lv = self::leaveWithTypeQuery()->where('app_leave.docnumber', $docnumber)->first();
            if ($lv) {
                return self::leaveDetails($lv);
            }
        }

        // 3. Official Business Trip (starts with OBT or type obt/trip)
        if (str_starts_with($idUpper, 'OBT') || str_contains($typeLower, 'obt') || str_contains($typeLower, 'trip')) {
            $obt = AppOfficialBusinessTrip::where('docnumber', $docnumber)->first();
            if ($obt) {
                return self::tripDetails($obt);
            }
        }

        // 4. Change Shift (starts with CS or type cs/shift)
        if (str_starts_with($idUpper, 'CS') || str_contains($typeLower, 'cs') || str_contains($typeLower, 'shift')) {
            $cs = self::changeShiftWithShiftsQuery()->where('app_shift.docnumber', $docnumber)->first();
            if ($cs) {
                return self::changeShiftDetails($cs);
            }
        }

        // 5. Attendance Adjustment (starts with AA or type aa/adjustment)
        if (str_starts_with($idUpper, 'AA') || str_contains($typeLower, 'aa') || str_contains($typeLower, 'adjustment')) {
            $aa = AppAdjustment::where('docnumber', $docnumber)->first();
            if ($aa) {
                return self::adjustmentDetails($aa);
            }
        }

        // Generic fallback: check AppOvertime by docnumber
        $ot = AppOvertime::where('docnumber', $docnumber)->first();
        if ($ot) {
            $planhrs = $ot->planhrs ?? $ot->hrs;
            return [
                'id'           => $ot->docnumber,
                'type'         => 'overtime',
                'title'        => 'Overtime Request',
                'remarks'      => $ot->remarks,
                'date'         => $ot->date_from ? ('Date: ' . date('Y-m-d', strtotime($ot->date_from))) : ($ot->date ? "Date: {$ot->date}" : null),
                'plannedHours' => $planhrs ? "{$planhrs} hrs" : null,
                'totalHours'   => $planhrs ? "{$planhrs} hrs" : null,
            ];
        }

        return [];
    }

    public static function stripCodeBlocks(?string $text): string
    {
        if (empty($text)) {
            return '';
        }
        // 1. Remove closed code blocks ```[lang]?\n?(content)\n?``` -> content
        $text = preg_replace('/```(?:[a-zA-Z0-9_#-]+)?\r?\n?([\s\S]*?)\r?\n?```/m', '$1', $text);
        // 2. Remove unclosed code blocks ```[lang]?\n?(content) -> content
        $text = preg_replace('/```(?:[a-zA-Z0-9_#-]+)?\r?\n?([\s\S]*)/m', '$1', $text);
        // 3. Remove inline code backticks `code` -> code
        $text = preg_replace('/`([^`\r\n]+)`/', '$1', $text);
        // 4. Remove any stray triple backticks
        $text = str_replace('```', '', $text);
        // 5. Replace newlines with spaces for single-line preview
        $text = preg_replace('/\r?\n+/', ' ', $text);
        return trim($text);
    }
}

