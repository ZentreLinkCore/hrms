<?php

namespace App\Queries\Messages;

use App\Queries\Query;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\AccountDetailVW;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class GetConversationsQuery extends Query
{
    public static function execute($params = [])
    {
        $user = auth()->user();
        if (!$user) {
            return [];
        }

        // QUERY 1: Fetch conversations with members eager loaded
        // Eager loading members eliminates N×1 queries for DM name/avatar lookups
        $conversations = Conversation::visibleTo($user)
        ->where(function ($stQuery) {
            if (\Illuminate\Support\Facades\Schema::hasColumn('conversations', 'status')) {
                $stQuery->where('conversations.status', '!=', 0);
            }
        })
        // Only what the list reads from each member (id, name, picture) - not every Account column
        ->with(['members' => fn ($members) => $members->select('accounts.id', 'accounts.fname', 'accounts.lname', 'accounts.pic')])
        ->get();

        if ($conversations->isEmpty()) {
            return [];
        }

        $conversationIds = $conversations->pluck('id')->toArray();

        // Unread counts only make sense for conversations the user belongs to (a member, or a system /
        // announcement channel): counting a public channel they have not joined is thrown away below.
        $joinedConversationIds = $conversations->filter(function ($conv) use ($user) {
            $isDefault = $conv->isSystemChannel()
                || in_array(strtolower(trim($conv->name)), ['general', 'company announcements']);
            $isSystem  = (bool) ($conv->is_system ?? $isDefault);

            return $isSystem
                || $conv->type === 'announcement'
                || $conv->members->contains(fn ($m) => (int) $m->id === (int) $user->id);
        })->pluck('id')->all();

        // The position and unit of every direct-message partner, in one query instead of one per row.
        $dmPartnerIds = $conversations
            ->filter(fn ($conv) => in_array($conv->type, ['dm', 'direct']))
            ->map(fn ($conv) => $conv->members->first(fn ($m) => (int) $m->id !== (int) $user->id)?->id)
            ->filter()->unique()->values()->all();
        $accountDetails = empty($dmPartnerIds)
            ? collect()
            : AccountDetailVW::whereIn('id', $dmPartnerIds)->get()->keyBy('id');

        // QUERY 2: Get the last message per conversation in a single JOIN query
        // Replaces N separate "Message::where(...)->orderBy(...)->first()" calls
        // Includes thread replies so the latest conversation activity is always reflected
        $lastMessageSubquery = Message::whereIn('conversation_id', $conversationIds)
            ->where(function ($delQuery) {
                if (\Illuminate\Support\Facades\Schema::hasColumn('messages', 'is_deleted')) {
                    $delQuery->where('is_deleted', false);
                }
                $delQuery->where('text', '!=', 'This message was deleted.')
                    ->where('text', '!=', 'You deleted this message');
            })
            ->select('conversation_id', DB::raw('MAX(id) as max_id'))
            ->groupBy('conversation_id');

        $lastMessages = Message::with('attachments')
            ->joinSub($lastMessageSubquery, 'lm', function ($join) {
                $join->on('messages.conversation_id', '=', 'lm.conversation_id')
                     ->on('messages.id', '=', 'lm.max_id');
            })
            ->select('messages.*')
            ->get()
            ->keyBy('conversation_id');

        // Read last_read positions from cache or database (in-memory optimized with fallback)
        $lastReadMap = [];
        foreach ($joinedConversationIds as $convId) {
            $lastReadMap[$convId] = (int) Cache::remember("last_read_{$convId}_{$user->id}", 86400, function () use ($convId, $user) {
                $member = DB::table('conversation_members')
                    ->where('conversation_id', $convId)
                    ->where('account_id', $user->id)
                    ->first();
                return $member ? (int) $member->last_read_message_id : 0;
            });
        }

        // QUERY 3: Get unread counts for ALL conversations in a single query
        // Uses CASE WHEN to apply per-conversation last_read thresholds
        // Replaces N separate count() queries
        $unreadCounts = collect();
        if (!empty($lastReadMap)) {
            $caseWhen = collect($lastReadMap)
                ->map(fn($lastReadId, $convId) => "WHEN {$convId} THEN {$lastReadId}")
                ->join(' ');

            $unreadCounts = DB::table('messages')
                ->select('conversation_id', DB::raw('COUNT(*) as cnt'))
                ->whereIn('conversation_id', $joinedConversationIds)
                ->where('sender_id', '!=', $user->id)
                ->whereRaw("id > (CASE conversation_id {$caseWhen} ELSE 0 END)")
                ->where(function ($delQuery) {
                    if (\Illuminate\Support\Facades\Schema::hasColumn('messages', 'is_deleted')) {
                        $delQuery->where('is_deleted', false);
                    }
                    $delQuery->where('text', '!=', 'This message was deleted.')
                        ->where('text', '!=', 'You deleted this message');
                })
                ->groupBy('conversation_id')
                ->pluck('cnt', 'conversation_id');
        }

        // QUERY 4: Get max last_read_message_id of other members per conversation in a single query
        $otherLastReadMap = DB::table('conversation_members')
            ->select('conversation_id', DB::raw('MAX(last_read_message_id) as max_read_id'))
            ->whereIn('conversation_id', $conversationIds)
            ->where('account_id', '!=', $user->id)
            ->groupBy('conversation_id')
            ->pluck('max_read_id', 'conversation_id');

        // QUERY 5: Pending join requests for current user and pending count for admins
        $userPendingRequests = [];
        $pendingCounts = [];
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('channel_join_requests')) {
                $userPendingRequests = DB::table('channel_join_requests')
                    ->where('account_id', $user->id)
                    ->where('status', 'pending')
                    ->whereIn('conversation_id', $conversationIds)
                    ->pluck('status', 'conversation_id')
                    ->toArray();

                $pendingCounts = DB::table('channel_join_requests')
                    ->where('status', 'pending')
                    ->whereIn('conversation_id', $conversationIds)
                    ->groupBy('conversation_id')
                    ->select('conversation_id', DB::raw('COUNT(*) as cnt'))
                    ->pluck('cnt', 'conversation_id')
                    ->toArray();
            }
        } catch (\Throwable $e) {}

        // Map to output — no more per-iteration DB queries
        return $conversations->map(function ($conv) use ($user, $lastMessages, $unreadCounts, $otherLastReadMap, $userPendingRequests, $pendingCounts, $accountDetails) {
            // Role-based visibility override for Manager discussions
            if ($conv->role === 'manager' && !in_array((int)$user->role_access, [1, 2, 7])) {
                return null;
            }

            $isDefault = $conv->isSystemChannel()
                || in_array(strtolower(trim($conv->name)), ['general', 'company announcements']);
            $isSystem  = (bool)($conv->is_system ?? $isDefault);
            $memberIds = $conv->members->pluck('id')->map(fn($id) => (int)$id)->all();
            $isMember  = in_array((int)$user->id, $memberIds, true) || $isSystem || $conv->type === 'announcement';

            $lastMessage     = $lastMessages->get($conv->id);
            $unreadCount     = (int) $unreadCounts->get($conv->id, 0);
            $isLastSystem    = $lastMessage && !empty($lastMessage->system_event);
            $lastMessageSent = ($lastMessage && !$isLastSystem)
                ? ((int)$lastMessage->sender_id === (int)$user->id)
                : false;
            $maxOtherReadId  = (int) $otherLastReadMap->get($conv->id, 0);
            $lastMessageRead = $lastMessageSent
                ? ($maxOtherReadId >= $lastMessage->id)
                : true;

            // No unread count if user is NOT a member of this conversation
            if (!$isMember) {
                $unreadCount = 0;
            }

            // No unread count if the last message is from self
            if ($lastMessage && $lastMessageSent) {
                $unreadCount = 0;
            }

            $name        = $conv->name;
            $online      = false;
            $jobTitle    = '';
            $department  = '';
            $avatar      = null;

            $otherMember = null;
            if ($conv->type === 'dm' || $conv->type === 'direct') {
                // Members already eager loaded — zero extra query
                $otherMember = $conv->members->first(fn($m) => (int)$m->id !== (int)$user->id);
                if ($otherMember) {
                    $name   = $otherMember->fname . ' ' . $otherMember->lname;
                    $online = true;
                    // Pull real position and unit from the account detail view
                    $detail     = $accountDetails->get((int)$otherMember->id);
                    $jobTitle   = $detail?->position ?: 'Staff';
                    $department = $detail?->unit ?: 'Operations';
                    $avatar     = $otherMember->pic
                        ? asset('assets/images/profile/' . $otherMember->pic)
                        : null;
                }
            } else {
                $online = true; // Channels always active
                $avatar = $conv->avatar;
            }

            $lastMessageText = 'No messages yet';
            $lastAttachmentType = null;
            if ($lastMessage) {
                if (!empty(trim($lastMessage->text ?? '')) && $lastMessage->text !== 'This message was deleted.' && $lastMessage->text !== 'You deleted this message') {
                    $lastMessageText = self::stripCodeBlocks($lastMessage->text);
                } elseif ($lastMessage->linked_ticket_title) {
                    $lastMessageText = 'Ticket: ' . $lastMessage->linked_ticket_title;
                } elseif ($lastMessage->attachments && $lastMessage->attachments->isNotEmpty()) {
                    $att = $lastMessage->attachments->first();
                    $attType = strtolower($att->type ?? '');
                    $lastAttachmentType = $attType;
                    if (str_contains($attType, 'image') || in_array($attType, ['image', 'photo', 'gif'])) {
                        $lastMessageText = 'Sent a photo';
                    } elseif (str_contains($attType, 'video') || in_array($attType, ['video'])) {
                        $lastMessageText = 'Sent a video';
                    } elseif (str_contains($attType, 'audio') || in_array($attType, ['audio', 'voice'])) {
                        $lastMessageText = 'Sent a voice message';
                    } else {
                        $lastMessageText = 'Sent a file';
                    }
                }
            }

            $isSystem = isset($conv->is_system)
                ? (bool) $conv->is_system
                : ($conv->type !== 'dm' && $conv->type !== 'direct' && (empty($conv->created_by) || in_array((int)$conv->id, [1, 2])));
            $isDefault = $isSystem;

            $isCurrentUserAdmin = false;
            $adminIds = [];
            if ($conv->type === 'channel' && !$isDefault) {
                $userPivot = $conv->members->first(fn($m) => (int)$m->id === (int)$user->id);
                $isCreator = isset($conv->created_by) && (int)$conv->created_by === (int)$user->id;
                $isCoAdmin = $userPivot && isset($userPivot->pivot) && !empty($userPivot->pivot->is_admin);

                if ($isCreator || $isCoAdmin) {
                    $isCurrentUserAdmin = true;
                }

                $adminIds = $conv->members->filter(fn($m) => !empty($m->pivot->is_admin))->pluck('id')->map(fn($id) => (int)$id)->all();
                if (isset($conv->created_by) && (int)$conv->created_by > 0) {
                    $adminIds[] = (int)$conv->created_by;
                    $adminIds = array_values(array_unique($adminIds));
                }
            }

            $isPrivate = (bool)($conv->is_private ?? false);
            $isArchived = (bool)($conv->is_archived ?? false);
            $status = isset($conv->status) ? (int)$conv->status : 1;

            $isThreadReply = $lastMessage ? !empty($lastMessage->reply_to_id) : false;

            $requiresApproval = (bool)($conv->requires_approval ?? false);
            $hasPendingJoinRequest = isset($userPendingRequests[$conv->id]);
            $pendingRequestsCount = (int)($pendingCounts[$conv->id] ?? 0);

            return [
                'id'                      => $conv->id,
                'name'                    => $name,
                'type'                    => $conv->type,
                'isDefault'               => (bool)$isDefault,
                'is_system'               => $isSystem,
                'isMember'                => $isMember,
                'is_member'               => $isMember,
                'requires_approval'       => $requiresApproval,
                'requiresApproval'        => $requiresApproval,
                'has_pending_join_request'=> $hasPendingJoinRequest,
                'hasPendingJoinRequest'   => $hasPendingJoinRequest,
                'pending_requests_count'  => $pendingRequestsCount,
                'pendingRequestsCount'    => $pendingRequestsCount,
                'created_by'              => $conv->created_by ? (int)$conv->created_by : null,
                'isPrivate'       => $isPrivate,
                'is_private'      => $isPrivate,
                'isArchived'      => $isArchived,
                'is_archived'     => $isArchived,
                'status'          => $status,
                'adminIds'        => $adminIds,
                'memberIds'       => $memberIds,
                'avatar'          => $avatar,
                'lastMessage'     => $lastMessageText,
                'lastAttachmentType' => $lastAttachmentType,
                'lastMessageSent' => $lastMessageSent,
                'lastMessageRead' => $lastMessageRead,
                'isThreadReply'   => $isThreadReply,
                'lastMessageIsThread' => $isThreadReply,
                'last_message_is_thread' => $isThreadReply,
                'lastMessageThreadRootId' => $lastMessage ? $lastMessage->reply_to_id : null,
                'time'            => $lastMessage
                    ? $lastMessage->created_at->format('h:i A')
                    : 'Just now',
                'unread'          => $unreadCount > 0,
                'unreadCount'     => $unreadCount,
                'last_read_message_id' => $lastReadMap[$conv->id] ?? 0,
                'online'          => $online,
                'description'     => $conv->description,
                'jobTitle'        => $jobTitle,
                'department'      => $department,
                'role'            => ($conv->type === 'dm' || $conv->type === 'direct') ? ($jobTitle ?: 'Staff') : ($conv->department ?: ($conv->role === 'all' ? null : $conv->role)),
                'isAdmin'         => $isCurrentUserAdmin,
                'isCurrentUserAdmin' => $isCurrentUserAdmin,
                'other_user_id'   => (($conv->type === 'dm' || $conv->type === 'direct') && $otherMember) ? (int)$otherMember->id : null,
                'other_user_name' => (($conv->type === 'dm' || $conv->type === 'direct') && $otherMember) ? ($otherMember->fname . ' ' . $otherMember->lname) : null,
                'other_user_avatar' => (($conv->type === 'dm' || $conv->type === 'direct') && $otherMember && $otherMember->pic) ? asset('assets/images/profile/' . $otherMember->pic) : null,
                'lastMessageTimestamp' => $lastMessage
                    ? $lastMessage->created_at->timestamp
                    : ($conv->updated_at ? $conv->updated_at->timestamp : 0),
            ];
        })
        ->filter()
        ->sortByDesc('lastMessageTimestamp')
        ->values()
        ->all();
    }

    /**
     * Strips markdown codeblock and inline code formatting from last message previews.
     */
    public static function stripCodeBlocks(?string $text): string
    {
        if (!$text) {
            return '';
        }
        // 1. Remove closed code blocks ```[lang]?\n(code)\n``` -> (code)
        $str = preg_replace('/```(?:[a-zA-Z0-9_#-]+)?[\r\n]*([\s\S]*?)```/u', '$1', $text);
        // 2. Remove unclosed code blocks ```[lang]?\n(code) -> (code)
        $str = preg_replace('/```(?:[a-zA-Z0-9_#-]+)?[\r\n]*([\s\S]*)/u', '$1', $str);
        // 3. Remove inline code backticks `code` -> code
        $str = preg_replace('/`([^`\r\n]+)`/u', '$1', $str);
        // 4. Remove any stray triple backticks
        $str = str_replace('```', '', $str);
        // 5. Replace newlines with spaces for clean single-line preview display
        $str = preg_replace('/\s+/u', ' ', $str);
        return trim($str);
    }
}
