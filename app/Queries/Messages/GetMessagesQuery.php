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
            ->where(function ($delQuery) {
                if (\Illuminate\Support\Facades\Schema::hasColumn('messages', 'is_deleted')) {
                    $delQuery->where('is_deleted', false);
                }
                $delQuery->where('text', '!=', 'This message was deleted.')
                    ->where('text', '!=', 'You deleted this message');
            })
            ->with(['sender', 'reactions.user:id,fname,lname', 'attachments', 'parent.sender'])
            ->where(function ($threadQuery) {
                // A thread reply belongs to its thread, not the room. The one
                // exception is a reply whose author chose "Also send to
                // #channel", which appears in both places.
                $threadQuery->whereNull('reply_to_id');

                if (\Illuminate\Support\Facades\Schema::hasColumn('messages', 'is_thread_broadcast')) {
                    $threadQuery->orWhere('is_thread_broadcast', true);
                }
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

            $minBeforeId = $beforeBatch->isNotEmpty() ? $beforeBatch->min('id') : $targetId;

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
        $maxOtherReadId = (int) \Illuminate\Support\Facades\DB::table('conversation_members')
            ->where('conversation_id', $conversation->id)
            ->where('account_id', '!=', $user->id)
            ->max('last_read_message_id');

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
        $threadStats = self::threadStatsFor($messages->pluck('id')->all());

        $formattedMessages = $messages->map(function ($msg) use ($user, $maxOtherReadId, $threadStats) {
            return self::formatMessage($msg, $user, $maxOtherReadId, $threadStats[$msg->id] ?? null);
        })->all();

        return [
            'messages'          => $formattedMessages,
            'has_more'          => $hasMore,
            'max_other_read_id' => $maxOtherReadId,
            'user_last_read_id' => $userLastReadId,
            'reaction_updates'  => $reactionUpdates,
            'read_receipts'     => self::readReceiptsFor((int) $conversation->id, (int) $user->id),
        ];
    }

    /**
     * Reply count and last-reply time for each of the given root message ids.
     *
     * @param  array<int>  $rootIds
     * @return array<int, object>  keyed by root message id
     */
    public static function threadStatsFor(array $rootIds): array
    {
        if (empty($rootIds)) {
            return [];
        }

        $directReplies = Message::whereIn('reply_to_id', $rootIds)
            ->where(function ($delQuery) {
                if (\Illuminate\Support\Facades\Schema::hasColumn('messages', 'is_deleted')) {
                    $delQuery->where('is_deleted', false);
                }
                $delQuery->where('text', '!=', 'This message was deleted.')
                    ->where('text', '!=', 'You deleted this message');
            })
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
            ? Message::whereIn('reply_to_id', array_keys($replyToRoot))
                ->where(function ($delQuery) {
                    if (\Illuminate\Support\Facades\Schema::hasColumn('messages', 'is_deleted')) {
                        $delQuery->where('is_deleted', false);
                    }
                    $delQuery->where('text', '!=', 'This message was deleted.')
                        ->where('text', '!=', 'You deleted this message');
                })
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

    /**
     * Read positions of everyone else in the conversation, for Messenger-style seen
     * avatars: the client puts each reader on the latest loaded message whose id is
     * <= their last_read_message_id, so one list serves the whole page - no per-message
     * lookups. Only active accounts that are members are listed, never the viewer, and
     * no one who has not read anything yet.
     *
     * With $threadRootId, positions are that thread's own read positions (kept in the
     * cache by markThreadAsRead), not the conversation's.
     *
     * @return array<int, array{id:int, name:string, avatar:?string, last_read_message_id:int, seen_at:?string}>
     */
    public static function readReceiptsFor(int $conversationId, int $viewerId, ?int $threadRootId = null): array
    {
        $members = \Illuminate\Support\Facades\DB::table('conversation_members')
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
            ])
            ->get();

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

        return $receipts;
    }

    /**
     * The long-press "Seen by" list for one message: everyone but the viewer and the
     * message's sender whose read position is at or past it. Same source and rules as
     * readReceiptsFor(), so on the newest message it lists exactly the readers whose seen
     * avatars sit under it. With $threadRootId, the thread's own positions are used.
     *
     * @return array<int, array>  most recently seen first
     */
    public static function seenByFor(int $conversationId, int $viewerId, int $messageId, int $senderId, ?int $threadRootId = null): array
    {
        $readers = array_values(array_filter(
            self::readReceiptsFor($conversationId, $viewerId, $threadRootId),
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

    public static function resolveAvatarUrl(?string $pic): ?string
    {
        if (empty($pic)) {
            return null;
        }
        $trimmed = trim($pic);
        $lower = strtolower($trimmed);
        if (
            $lower === 'default.webp' ||
            $lower === 'default.png' ||
            $lower === 'default.jpg' ||
            str_ends_with($lower, '/default.webp') ||
            str_ends_with($lower, '/default.png') ||
            str_ends_with($lower, '/default.jpg') ||
            str_contains($lower, 'placeholder') ||
            str_contains($lower, 'mock')
        ) {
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
     */
    public static function formatMessage($msg, $user, int $maxOtherReadId, $threadStat = null): array
    {
        // Format reactions using canonical handler helper (ensures REST and real-time shapes match identically)
        $reactionsGrouped = \App\Handlers\Messages\ToggleReactionHandler::formatReactions($msg->reactions, (int)$user->id);

        // Format time (clean 12h format for message bubbles)
        $timeStr = $msg->created_at ? $msg->created_at->format('g:i A') : '';

        $isSentByMe = (int)$msg->sender_id === (int)$user->id;
        $isRead = $isSentByMe ? ($maxOtherReadId >= $msg->id) : true;
        $isDeleted = (bool) ($msg->is_deleted || $msg->text === 'This message was deleted.' || $msg->text === 'You deleted this message');
        $displayText = $isDeleted ? ($isSentByMe ? 'You deleted this message' : 'This message was deleted') : $msg->text;
        $isEdited = !$isDeleted && (bool) ($msg->is_edited || ($msg->updated_at && $msg->created_at && $msg->updated_at->diffInSeconds($msg->created_at) > 1));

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
            try {
                $application = ProcessApprovalDecisionHandler::findByDocnumber((string) $msg->linked_ticket_id);
            } catch (\Throwable $e) {
                $application = null; // an application nobody can be shown is shown no details
            }
            $linkedTicket = self::buildLinkedTicketPayload($msg, $application);
        }
        if ($linkedTicket !== null) {
            $canDecide = self::viewerCanDecide($msg, $user, $linkedTicket, $application);
            $linkedTicket['can_approve'] = $canDecide;
            $linkedTicket['canApprove'] = $canDecide;
        }

        // Mentions for THIS viewer, resolved once per message. Text with none of @ # :// 💬 cannot hold a
        // mention, and resolving it loads the conversation and every member for nothing.
        $viewerMentions = [];
        if (!$msg->is_deleted) {
            $rawMentions = $msg->mentions;
            $mayHaveMentions = !empty($msg->text) && (bool) preg_match('/[@#]|:\/\/|💬/u', $msg->text);
            if ($mayHaveMentions && (empty($rawMentions) || str_contains($msg->text, '#') || str_contains($msg->text, '://') || str_contains($msg->text, '💬'))) {
                $rawMentions = ResolveMentionsAction::execute([
                    'mentions'        => $rawMentions,
                    'text'            => $msg->text,
                    'conversation_id' => $msg->conversation_id,
                ]);
            }
            $viewerMentions = !empty($rawMentions) ? ResolveMentionsAction::formatForViewer($rawMentions, (int)$user->id) : [];
        }

        return [
            'id' => $msg->id,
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

    protected static function buildLinkedTicketPayload($msg, $application = null): array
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

        $resolvedApp = self::resolveApplicationDetails($msg->linked_ticket_id, self::typeHintFor($application));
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
        }

        // 2. Leave (starts with LV or type leave)
        if (str_starts_with($idUpper, 'LV') || str_contains($typeLower, 'leave')) {
            $lv = AppLeave::where('app_leave.docnumber', $docnumber)
                ->leftJoin('leaves', 'app_leave.idleave', '=', 'leaves.id')
                ->select('app_leave.*', 'leaves.type as leave_type_name', 'leaves.alias as leave_alias')
                ->first();
            if ($lv) {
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
        }

        // 3. Official Business Trip (starts with OBT or type obt/trip)
        if (str_starts_with($idUpper, 'OBT') || str_contains($typeLower, 'obt') || str_contains($typeLower, 'trip')) {
            $obt = AppOfficialBusinessTrip::where('docnumber', $docnumber)->first();
            if ($obt) {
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
        }

        // 4. Change Shift (starts with CS or type cs/shift)
        if (str_starts_with($idUpper, 'CS') || str_contains($typeLower, 'cs') || str_contains($typeLower, 'shift')) {
            $cs = AppChangeShift::where('app_shift.docnumber', $docnumber)
                ->leftJoin('shift as new_shift', 'app_shift.newshiftid', '=', 'new_shift.id')
                ->leftJoin('shift as old_shift', 'app_shift.oldshiftid', '=', 'old_shift.id')
                ->select(
                    'app_shift.*',
                    'new_shift.type as new_shift_type',
                    'new_shift.stime as new_shift_stime',
                    'new_shift.ftime as new_shift_ftime',
                    'old_shift.type as old_shift_type',
                    'old_shift.stime as old_shift_stime',
                    'old_shift.ftime as old_shift_ftime'
                )
                ->first();
            if ($cs) {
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
        }

        // 5. Attendance Adjustment (starts with AA or type aa/adjustment)
        if (str_starts_with($idUpper, 'AA') || str_contains($typeLower, 'aa') || str_contains($typeLower, 'adjustment')) {
            $aa = AppAdjustment::where('docnumber', $docnumber)->first();
            if ($aa) {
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

    private static function formatMessageTime(Carbon $dateTime)
    {
        if ($dateTime->isToday()) {
            return $dateTime->format('h:i A');
        } elseif ($dateTime->isYesterday()) {
            return 'Yesterday ' . $dateTime->format('h:i A');
        } else {
            return $dateTime->format('M d, h:i A');
        }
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

