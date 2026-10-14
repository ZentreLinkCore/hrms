<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Account;
use App\Models\AccountDetailVW;
use App\Queries\Messages\GetConversationsQuery;
use App\Queries\Messages\GetMessagesQuery;
use App\Queries\Messages\GetThreadRepliesQuery;
use App\Queries\Messages\GetPinnedMessagesQuery;
use App\Queries\Messages\SearchMentionsQuery;
use App\Queries\Messages\SearchMessagesQuery;
use App\Handlers\Messages\SendMessageHandler;
use App\Handlers\Messages\ToggleReactionHandler;
use App\Handlers\Messages\TogglePinMessageHandler;
use App\Actions\Messages\AdvanceThreadReadAction;
use App\Actions\Messages\GeneralAccessAction;
use App\Actions\Messages\IsCurrentApproverAction;
use App\Handlers\Approval\ProcessApprovalDecisionHandler;
use App\Actions\Messages\RecordSystemEventAction;
use App\Actions\Messages\UpsertConversationMemberAction;
use App\Models\AppOvertime;
use App\Models\AppLeave;
use App\Models\AppOfficialBusinessTrip;
use App\Models\AppChangeShift;
use App\Models\AppAdjustment;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class MessagesController extends Controller
{
    /**
     * Fetches the conversation and checks General system channel access for the
     * current user. Returns null if access is allowed, or a 403 JsonResponse if
     * the conversation is a system channel and the user's account is inactive.
     *
     * Keeps individual method changes to 2 lines:
     *   if ($denied = $this->checkSystemChannelAccess($id)) return $denied;
     *
     * @param  int|string  $conversationId
     * @return \Illuminate\Http\JsonResponse|null
     */
    private function checkSystemChannelAccess($conversationId): ?\Illuminate\Http\JsonResponse
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $conversation = Conversation::find($conversationId);
        if (!$conversation) {
            return null; // Let the downstream method handle 404
        }

        return GeneralAccessAction::guard($conversation, $user);
    }

    /**
     * Tell everyone in the conversation that this user's read position advanced, so
     * their seen avatar moves to the newer message. $threadRootId is set for a thread's
     * own read position. A failed broadcast never fails the read itself.
     */
    private function broadcastReadPosition(int $conversationId, $user, int $lastReadId, ?int $threadRootId = null): void
    {
        try {
            broadcast(new \App\Events\Messages\MessagesRead(
                conversationId: $conversationId,
                readerId: (int) $user->id,
                readerName: trim("{$user->fname} {$user->lname}"),
                readerAvatar: GetMessagesQuery::resolveAvatarUrl($user->pic),
                lastReadId: $lastReadId,
                seenAt: now()->toIso8601String(),
                seenTime: now()->format('g:i A'),
                threadRootId: $threadRootId
            ));
        } catch (\Throwable $e) {
            Log::warning('[MessagesController::broadcastReadPosition] MessagesRead broadcast failed: ' . $e->getMessage());
        }
    }

    public function getConversations(Request $request)
    {
        try {
            $conversations = GetConversationsQuery::execute();
            return response()->json([
                'success' => true,
                'data' => $conversations
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getConversation(Request $request, $id)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            if ($denied = $this->checkSystemChannelAccess($id)) return $denied;

            $conversations = GetConversationsQuery::execute();
            $conversation = collect($conversations)->first(fn($c) => (int)($c['id'] ?? 0) === (int)$id);

            if (!$conversation) {
                $convModel = \App\Models\Conversation::visibleTo($user)->with('members')->find($id);
                if (!$convModel) {
                    return response()->json(['success' => false, 'message' => 'Channel not found or you do not have permission to access it.'], 404);
                }
                $memberIds = $convModel->members ? $convModel->members->pluck('id')->map(fn($mId) => (int)$mId)->all() : [];
                $isSystem = (bool)($convModel->is_system ?? false);
                $isMember = in_array((int)$user->id, $memberIds, true) || $isSystem;
                $requiresApproval = (bool)($convModel->requires_approval ?? false);
                $hasPendingRequest = false;
                try {
                    if (\Illuminate\Support\Facades\Schema::hasTable('channel_join_requests')) {
                        $hasPendingRequest = DB::table('channel_join_requests')
                            ->where('conversation_id', $convModel->id)
                            ->where('account_id', $user->id)
                            ->where('status', 'pending')
                            ->exists();
                    }
                } catch (\Throwable $e) {}

                $conversation = [
                    'id'                       => (int)$convModel->id,
                    'name'                     => $convModel->name,
                    'type'                     => $convModel->type,
                    'description'              => $convModel->description,
                    'avatar'                   => $convModel->avatar,
                    'status'                   => $convModel->status ?? 1,
                    'isArchived'               => (bool)($convModel->is_archived ?? false),
                    'is_archived'              => (bool)($convModel->is_archived ?? false),
                    'is_system'                => $isSystem,
                    'isMember'                 => $isMember,
                    'is_member'                => $isMember,
                    'requires_approval'        => $requiresApproval,
                    'requiresApproval'         => $requiresApproval,
                    'has_pending_join_request' => $hasPendingRequest,
                    'hasPendingJoinRequest'    => $hasPendingRequest,
                    'memberIds'                => $memberIds,
                    'totalMembers'             => count($memberIds),
                    // Public fields only: a member row is a full Account (tax, social-security and bank ids).
                    'members'                  => ($convModel->members ?? collect())->map(fn($m) => [
                        'id'     => (int) $m->id,
                        'name'   => trim(($m->fname ?? '') . ' ' . ($m->lname ?? '')),
                        'fname'  => $m->fname,
                        'lname'  => $m->lname,
                        'avatar' => \App\Queries\Messages\GetMessagesQuery::resolveAvatarUrl($m->pic ?? null),
                    ])->values()->all(),
                ];
            }

            return response()->json([
                'success' => true,
                'data' => $conversation
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getMessage(Request $request, $id)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            $message = \App\Models\Message::with(['sender', 'attachments'])->find($id);
            if (!$message) {
                return response()->json(['success' => false, 'message' => 'Message not found'], 404);
            }

            $conv = \App\Models\Conversation::visibleTo($user)->find($message->conversation_id);
            if (!$conv) {
                return response()->json(['success' => false, 'message' => 'Unauthorized to view this message'], 403);
            }

            // AC-75: an inactive account cannot read a System channel's message text.
            if ($denied = $this->checkSystemChannelAccess($message->conversation_id)) return $denied;

            $sender = $message->sender;
            $senderName = $sender ? (trim(($sender->fname ?? '') . ' ' . ($sender->lname ?? '')) ?: ($sender->fullname ?? 'User')) : 'Unknown';
            $senderAvatar = $sender ? \App\Queries\Messages\GetMessagesQuery::resolveAvatarUrl($sender->pic ?? $sender->avatar ?? null) : null;

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => (int)$message->id,
                    'conversation_id' => (int)$message->conversation_id,
                    'conversation_name' => $conv->name,
                    'conversation_type' => $conv->type,
                    'is_private' => (bool)($conv->is_private ?? false),
                    'sender_id' => (int)$message->sender_id,
                    'sender_name' => $senderName,
                    'sender_avatar' => $senderAvatar,
                    'text' => $message->text,
                    'created_at' => $message->created_at ? $message->created_at->toIso8601String() : null,
                    'created_at_formatted' => $message->created_at ? $message->created_at->format('M jS, g:i A') : null,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function getMessages(Request $request, $id)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            // AC-32 / AC-34: block inactive users from reading General messages.
            if ($denied = $this->checkSystemChannelAccess($id)) return $denied;

            $sinceId  = $request->input('since_id');
            $beforeId = $request->input('before_id');
            $aroundId = $request->input('around_id') ?? $request->input('around');
            // A page of messages, never more than 100 whatever the client asks for.
            $limit    = max(1, min(100, (int) $request->input('limit', 25)));

            $result = GetMessagesQuery::execute([
                'conversation_id' => $id,
                'since_id'        => $sinceId,
                'before_id'       => $beforeId,
                'around_id'       => $aroundId,
                'limit'           => $limit,
            ]);

            $messages          = $result['messages'] ?? [];
            $hasMore           = (bool) ($result['has_more'] ?? false);
            $maxOtherReadId    = (int) ($result['max_other_read_id'] ?? 0);
            $userLastReadId    = (int) ($result['user_last_read_id'] ?? 0);
            $reactionUpdates   = $result['reaction_updates'] ?? [];

            // Check typing status.
            // Cache all member IDs of this conversation for 5 minutes.
            $isOtherUserTyping = false;
            $typingUser        = '';

            $allMemberIds = Cache::remember("conv_all_members_{$id}", 300, function () use ($id) {
                $conversation = Conversation::find($id);
                if (!$conversation) return [];
                return $conversation
                    ->members()
                    ->pluck('accounts.id')
                    ->toArray();
            });

            foreach ($allMemberIds as $memberId) {
                if ((int)$memberId === (int)$user->id) {
                    continue; // Skip the currently logged-in user
                }
                if (Cache::has("typing_{$id}_{$memberId}")) {
                    $isOtherUserTyping = true;
                    $typingUser        = Cache::get("typing_{$id}_{$memberId}");
                    break;
                }
            }

            return response()->json([
                'success'      => true,
                'data'         => $messages,
                'pagination'   => [
                    'has_more' => $hasMore,
                    'per_page' => (int) $limit,
                ],
                'has_more'           => $hasMore,
                'last_read_id'       => $maxOtherReadId,
                'user_last_read_id'  => $userLastReadId,
                'reaction_updates'   => $reactionUpdates,
                'read_receipts'      => $result['read_receipts'] ?? [],
                'typing'             => [
                    'is_typing' => $isOtherUserTyping,
                    'user'      => $typingUser,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function getUnreadCount(Request $request)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            // QUERY 1: Get conversation IDs where the user is an actual member (or system channel / announcement)
            $conversations = Conversation::where(function ($query) use ($user) {
                $query->whereHas('members', function ($mQuery) use ($user) {
                    $mQuery->where('account_id', $user->id);
                })
                ->orWhere('is_system', true)
                ->orWhere('type', 'announcement');
            })->get();

            $accessibleIds = $conversations->filter(function ($conv) use ($user) {
                return !($conv->role === 'manager' && !in_array((int)$user->role_access, [1, 2, 7]));
            })->pluck('id')->toArray();

            if (empty($accessibleIds)) {
                return response()->json(['success' => true, 'unread_count' => 0]);
            }

            // Read last_read positions from cache or database (in-memory optimized with fallback)
            $lastReadMap = [];
            foreach ($accessibleIds as $convId) {
                $lastReadMap[$convId] = (int) Cache::remember("last_read_{$convId}_{$user->id}", 86400, function () use ($convId, $user) {
                    $member = DB::table('conversation_members')
                        ->where('conversation_id', $convId)
                        ->where('account_id', $user->id)
                        ->first();
                    return $member ? (int) $member->last_read_message_id : 0;
                });
            }

            // QUERY 2: Single aggregated count using CASE WHEN per conversation threshold
            // Replaces N separate count() queries with one SQL statement
            $caseWhen = collect($lastReadMap)
                ->map(fn($lastReadId, $convId) => "WHEN {$convId} THEN {$lastReadId}")
                ->join(' ');

            $totalUnread = DB::table('messages')
                ->whereIn('conversation_id', $accessibleIds)
                ->where('sender_id', '!=', $user->id)
                ->whereRaw("id > (CASE conversation_id {$caseWhen} ELSE 0 END)")
                ->count();

            return response()->json([
                'success'      => true,
                'unread_count' => $totalUnread,
                'data'         => [
                    'unread_count' => $totalUnread,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function markConversationAsRead(Request $request, $id)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            // Marking read upserts a conversation_members row, so without this
            // check a non-member could add themselves to a private channel.
            $conversation = Conversation::find($id);
            if (!$conversation || !Conversation::isVisibleTo($id, $user)) {
                return response()->json(['success' => false, 'message' => 'Conversation not found'], 404);
            }

            // AC-34: block inactive users from General mark-read (which also upserts
            // a conversation_members row — we must not create one for inactive users).
            if ($denied = $this->checkSystemChannelAccess($id)) return $denied;

            $isMember = DB::table('conversation_members')
                ->where('conversation_id', $id)
                ->where('account_id', $user->id)
                ->exists();

            // Reading must never make anyone a member: membership is how a channel's join rule and
            // admin approval are enforced. Only a system channel (General) has no membership to
            // enforce, so only there does a first read create the row.
            if (!$isMember && !$conversation->is_system) {
                return response()->json([
                    'success'          => true,
                    'unread_count'     => 0,
                    'read_id'          => 0,
                    'last_read_id'     => 0,
                    'remaining_unread' => 0,
                ]);
            }

            // Find target message in this conversation (either specified message_id or latest)
            $targetMessageId = $request->input('message_id');
            $targetMessage = null;

            if ($targetMessageId !== null && is_numeric($targetMessageId)) {
                $targetMessage = Message::where('conversation_id', $id)
                    ->where('id', '<=', (int)$targetMessageId)
                    ->orderBy('id', 'desc')
                    ->first();
            }

            if (!$targetMessage) {
                $targetMessage = Message::where('conversation_id', $id)->orderBy('id', 'desc')->first();
            }

            $effectiveReadId = (int) DB::table('conversation_members')
                ->where('conversation_id', $id)
                ->where('account_id', $user->id)
                ->value('last_read_message_id');

            if ($targetMessage) {
                if ($isMember) {
                    // Advance only, in one statement: an overlapping, repeated or out-of-order
                    // request (reconnect, second device) can never move the position backward.
                    $advanced = DB::table('conversation_members')
                        ->where('conversation_id', $id)
                        ->where('account_id', $user->id)
                        ->where(function ($q) use ($targetMessage) {
                            $q->whereNull('last_read_message_id')
                              ->orWhere('last_read_message_id', '<', $targetMessage->id);
                        })
                        ->update(['last_read_message_id' => $targetMessage->id, 'updated_at' => now()]) > 0;
                } else {
                    // First read of a system channel creates the member row.
                    UpsertConversationMemberAction::readPosition((int) $id, (int) $user->id, (int) $targetMessage->id);
                    $advanced = true;
                }

                if ($advanced) {
                    $effectiveReadId = (int) $targetMessage->id;
                    Cache::put("last_read_{$id}_{$user->id}", $effectiveReadId);
                } else {
                    // Already at or past the target (possibly moved by a concurrent request).
                    $effectiveReadId = (int) DB::table('conversation_members')
                        ->where('conversation_id', $id)
                        ->where('account_id', $user->id)
                        ->value('last_read_message_id');
                }

                // Calculate remaining unread count for this conversation
                $remainingUnread = Message::where('conversation_id', $id)
                    ->where('sender_id', '!=', $user->id)
                    ->where('id', '>', $effectiveReadId)
                    ->where(function ($threadQuery) {
                        $threadQuery->whereNull('reply_to_id');
                        if (Schema::hasColumn('messages', 'is_thread_broadcast')) {
                            $threadQuery->orWhere('is_thread_broadcast', true);
                        }
                    })
                    ->where(function ($delQuery) {
                        if (Schema::hasColumn('messages', 'is_deleted')) {
                            $delQuery->where('is_deleted', false);
                        }
                        $delQuery->where('text', '!=', 'This message was deleted.')
                            ->where('text', '!=', 'You deleted this message');
                    })
                    ->count();

                $timeStr = $targetMessage->created_at ? $targetMessage->created_at->format('h:i A') : 'Just now';

                // Broadcast UnreadCountUpdated to current user so navbar/sidebar badge updates
                try {
                    broadcast(new \App\Events\Messages\UnreadCountUpdated(
                        userId: $user->id,
                        conversationId: (int)$id,
                        unreadCount: $remainingUnread,
                        lastMessage: mb_substr($targetMessage->text, 0, 80),
                        lastMessageTime: $timeStr,
                        lastMessageSent: ((int)$targetMessage->sender_id === (int)$user->id),
                        // The text above is the message that was READ, not the conversation's newest, so a
                        // client must take only the unread count from this event and keep its own preview.
                        isReadEcho: true
                    ));
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning('[MessagesController::markConversationAsRead] Broadcast failed: ' . $e->getMessage());
                }

                // Move this reader's seen avatar for everyone else - only when the position
                // actually advanced, so repeated reads broadcast nothing.
                if ($advanced) {
                    $this->broadcastReadPosition((int) $id, $user, $effectiveReadId);
                }

                return response()->json([
                    'success'          => true,
                    'message'          => 'Conversation read position updated',
                    'last_read_id'     => $effectiveReadId,
                    'remaining_unread' => $remainingUnread,
                ]);
            }

            return response()->json([
                'success'          => true,
                'message'          => 'No messages to mark as read',
                'last_read_id'     => $effectiveReadId,
                'remaining_unread' => 0,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function sendTypingEvent(Request $request, $id)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            // Typing is broadcast to the conversation — only from someone who can see it
            if (!Conversation::isVisibleTo($id, $user)) {
                return response()->json(['success' => false, 'message' => 'Conversation not found'], 404);
            }

            // AC-34: inactive users cannot send typing indicators in General.
            if ($denied = $this->checkSystemChannelAccess($id)) return $denied;

            $threadId = $request->input('thread_id') ? (int) $request->input('thread_id') : null;
            $isTyping = $request->has('is_typing') ? $request->boolean('is_typing') : true;

            $userName = trim($user->fname . ' ' . $user->lname);
            $cacheKey = $threadId ? "typing_{$id}_{$threadId}_{$user->id}" : "typing_{$id}_{$user->id}";

            if ($isTyping) {
                \Illuminate\Support\Facades\Cache::put($cacheKey, $userName, 5);
            } else {
                \Illuminate\Support\Facades\Cache::forget($cacheKey);
            }

            // Broadcast the typing event to other subscribers in the conversation
            try {
                broadcast(new \App\Events\Messages\UserTyping((int)$id, (int)$user->id, $userName, $threadId, $isTyping));
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('[MessagesController::sendTypingEvent] Broadcast failed: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function sendMessage(Request $request, $id)
    {
        try {
            // AC-33 / AC-34: block inactive users from posting to General.
            if ($denied = $this->checkSystemChannelAccess($id)) return $denied;

            $message = SendMessageHandler::execute([
                'conversation_id' => $id,
                'text' => $request->input('text', ''),
                'reply_to' => $request->input('reply_to_id', $request->input('reply_to')),
                'is_thread_broadcast' => $request->boolean('is_thread_broadcast', $request->boolean('isThreadBroadcast')),
                'attachments' => $request->input('attachments', []),
                'linked_ticket' => $request->input('linked_ticket', $request->input('linkedTicket')),
                'mentions' => $request->input('mentions', []),
                'client_id' => $request->input('client_id'),
            ]);

            return response()->json([
                'success' => true,
                'data' => $message
            ]);
        } catch (\Exception $e) {
            $status = ($e->getCode() >= 400 && $e->getCode() < 600) ? $e->getCode() : 500;
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], $status);
        }
    }

    public function searchMentions(Request $request)
    {
        try {
            $result = SearchMentionsQuery::execute($request->all());
            return response()->json([
                'success' => true,
                'data'    => $result['data'],
                'meta'    => $result['meta'],
            ]);
        } catch (\Exception $e) {
            $code = $e->getCode();
            $statusCode = is_numeric($code) && $code >= 400 && $code < 600 ? (int)$code : 500;
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], $statusCode);
        }
    }

    public function searchMessages(Request $request)
    {
        try {
            $result = SearchMessagesQuery::execute($request->all());
            return response()->json([
                'success'       => true,
                'data'          => $result['messages'],
                'messages'      => $result['messages'],
                'users'         => $result['users'] ?? [],
                'conversations' => $result['conversations'] ?? [],
                'channel'       => $result['channel'] ?? null,
                'pagination'    => $result['pagination'],
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('[MessagesController::searchMessages] Error: ' . $e->getMessage(), [
                'file'  => $e->getFile(),
                'line'  => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);
            $code = $e->getCode();
            $statusCode = is_numeric($code) && $code >= 400 && $code < 600 ? (int)$code : 500;
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], $statusCode);
        }
    }

    public function getThreadReplies(Request $request, $conversationId, $messageId)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            // AC-40: block inactive users from reading General thread replies.
            if ($denied = $this->checkSystemChannelAccess($conversationId)) return $denied;

            $isOriginalRoot = $request->boolean('original_root', false)
                || $request->boolean('params.original_root', false)
                || $request->input('original_root') == '1'
                || $request->input('original_root') === 'true';

            $result = GetThreadRepliesQuery::execute([
                'conversation_id' => $conversationId,
                'root_id'         => $messageId,
                'original_root'   => $isOriginalRoot,
            ]);

            if (empty($result['root'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Thread not found'
                ], 404);
            }

            $rootId = (int) ($result['root']['id'] ?? $messageId);
            $threadUserLastReadId = (int) Cache::get(GetMessagesQuery::threadReadCacheKey($rootId, (int) $user->id), 0);

            return response()->json([
                'success' => true,
                'data'    => [
                    'root'               => $result['root'],
                    'replies'            => $result['replies'],
                    'user_last_read_id'  => $threadUserLastReadId,
                    'read_receipts'      => $result['read_receipts'] ?? [],
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function markThreadAsRead(Request $request, $conversationId, $messageId)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            // AC-75: an inactive account cannot move a read position in a System channel.
            if ($denied = $this->checkSystemChannelAccess($conversationId)) return $denied;

            if (!Conversation::isVisibleTo($conversationId, $user)) {
                return response()->json(['success' => false, 'message' => 'Conversation not found'], 404);
            }

            $replyId = $request->input('reply_id') ?? $request->input('message_id');
            $rootId = (int) $messageId;

            if (!Message::where('conversation_id', $conversationId)->whereKey($rootId)->exists()) {
                return response()->json(['success' => false, 'message' => 'Thread not found'], 404);
            }

            if ($replyId && is_numeric($replyId)) {
                $targetReply = Message::where('conversation_id', $conversationId)
                    ->where(function ($q) use ($rootId) {
                        $q->where('id', $rootId)->orWhere('reply_to_id', $rootId);
                    })
                    ->where('id', '<=', (int)$replyId)
                    ->orderBy('id', 'desc')
                    ->first();

                // Never store an id that is not in the thread - that would mark unread replies read.
                $targetId = $targetReply ? (int)$targetReply->id : $rootId;
            } else {
                $latestReply = Message::where('conversation_id', $conversationId)
                    ->where('reply_to_id', $rootId)
                    ->orderBy('id', 'desc')
                    ->first();
                $targetId = $latestReply ? (int)$latestReply->id : $rootId;
            }

            $read = AdvanceThreadReadAction::execute([
                'thread_root_id' => $rootId,
                'account_id'     => (int) $user->id,
                'message_id'     => $targetId,
            ]);
            $effectiveReadId = $read['last_read_id'];

            if ($read['advanced']) {
                $this->broadcastReadPosition((int) $conversationId, $user, $effectiveReadId, $rootId);
            }

            return response()->json([
                'success'      => true,
                'message'      => 'Thread read position updated',
                'last_read_id' => $effectiveReadId,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getMessageSeenReceipts(Request $request, $conversationId, $messageId)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            // AC-75: an inactive account cannot see who read a System channel's messages.
            if ($denied = $this->checkSystemChannelAccess($conversationId)) return $denied;

            if (!Conversation::isVisibleTo($conversationId, $user)) {
                return response()->json(['success' => false, 'message' => 'Conversation not found'], 404);
            }

            $message = Message::where('conversation_id', $conversationId)->find($messageId);
            if (!$message) {
                return response()->json(['success' => false, 'message' => 'Message not found'], 404);
            }

            // Long-pressed inside a thread: threads keep their own read positions.
            $threadRootId = $request->filled('thread_root_id') ? (int) $request->input('thread_root_id') : null;
            if ($threadRootId !== null && $threadRootId !== (int) $message->id && (int) $message->reply_to_id !== $threadRootId) {
                $threadRootId = null; // the message is not in that thread
            }

            $seenBy = GetMessagesQuery::seenByFor(
                (int) $conversationId,
                (int) $user->id,
                (int) $message->id,
                (int) $message->sender_id,
                $threadRootId
            );

            return response()->json([
                'success'    => true,
                'message_id' => (int) $messageId,
                'seen_by'    => $seenBy,
                'seen_count' => count($seenBy),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getRecipients(Request $request)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            // Fetch public channels and announcements
            $channels = Conversation::visibleTo($user)->whereIn('type', ['channel', 'announcement'])->get()->map(function ($conv) {
                return [
                    'id' => $conv->id,
                    'name' => $conv->name,
                    'department' => 'Company Channel',
                    'isChannel' => true,
                    'isAnnouncement' => $conv->type === 'announcement',
                    'role' => $conv->role
                ];
            });

            // Fetch colleagues
            $colleaguesQuery = AccountDetailVW::where('status', '!=', 0);
            if (!$request->boolean('include_self')) {
                $colleaguesQuery->where('id', '!=', $user->id);
            }

            $colleagues = $colleaguesQuery
                ->get()
                ->map(function ($col) {
                    $fname = trim($col->fname ?? '');
                    $lname = trim($col->lname ?? '');
                    $fnameLname = trim($fname . ' ' . $lname);
                    return [
                        'id' => $col->id,
                        'name' => $fnameLname ?: $col->fullname,
                        'fname' => $col->fname,
                        'lname' => $col->lname,
                        'nickname' => $col->nickname,
                        'department' => $col->unit ?? 'Operations',
                        'jobTitle' => $col->position ?? 'Staff',
                        'avatar' => $col->profile ? asset('assets/images/profile/' . $col->profile) : null,
                        'online' => true // Simulating active status
                    ];
                });

            // Merge channels first, then colleagues
            $recipients = $channels->merge($colleagues)->values()->all();

            return response()->json([
                'success' => true,
                'data' => $recipients
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function createConversation(Request $request)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            $type = $request->input('type', 'dm');
            $recipientIds = $request->input('recipient_ids', []);
            $recipientId = $request->input('recipient_id');

            // Handle Group / Channel Conversation Creation
            if ($type === 'channel' || !empty($recipientIds)) {
                $groupName = trim($request->input('name', ''));
                if (empty($groupName)) {
                    $groupName = 'Team Group';
                }

                $memberIds = collect($recipientIds)
                    ->map(fn($id) => (int)$id)
                    ->push((int)$user->id)
                    ->unique()
                    ->values()
                    ->all();

                $isPrivate = $request->boolean('is_private') || $request->input('privacy') === 'private';
                $adminIds = collect($request->input('admin_ids', []))
                    ->map(fn($id) => (int)$id)
                    ->push((int)$user->id)
                    ->unique()
                    ->values()
                    ->all();

                $convData = [
                    'name'        => $groupName,
                    'type'        => 'channel',
                    'is_private'  => $isPrivate,
                    'description' => $request->input('description', ($isPrivate ? 'Private' : 'Public') . ' discussion channel created by ' . $user->fname . ' ' . $user->lname),
                ];

                try {
                    if (Schema::hasColumn('conversations', 'created_by')) {
                        $convData['created_by'] = $user->id;
                    }
                } catch (\Throwable $e) {}

                $conversation = Conversation::create($convData);

                try {
                    $hasIsAdmin = Schema::hasColumn('conversation_members', 'is_admin');
                } catch (\Throwable $e) {
                    $hasIsAdmin = false;
                }

                if ($hasIsAdmin) {
                    $syncData = [];
                    foreach ($memberIds as $mId) {
                        $syncData[$mId] = [
                            'is_admin' => in_array((int)$mId, $adminIds) ? 1 : 0,
                        ];
                    }
                    $conversation->members()->attach($syncData);
                } else {
                    $conversation->members()->attach($memberIds);
                }

                // Record channel_created system event
                $createdSysMsg = RecordSystemEventAction::execute([
                    'conversation_id' => $conversation->id,
                    'event_type'      => 'channel_created',
                    'actor_id'        => $user->id,
                ]);

                // If initial members were added alongside creator, record member_added event
                $otherMemberIds = collect($memberIds)->filter(fn($id) => (int)$id !== (int)$user->id)->values()->all();
                $memberAddedMsg = null;
                if (!empty($otherMemberIds)) {
                    $memberAddedMsg = RecordSystemEventAction::execute([
                        'conversation_id' => $conversation->id,
                        'event_type'      => 'member_added',
                        'actor_id'        => $user->id,
                        'target_user_ids' => $otherMemberIds,
                    ]);
                }

                $previewText = $memberAddedMsg ? $memberAddedMsg->text : ($createdSysMsg ? $createdSysMsg->text : "{$user->fname} {$user->lname} created #{$conversation->name}.");

                return response()->json([
                    'success' => true,
                    'data' => [
                        'id'                 => $conversation->id,
                        'name'               => $conversation->name,
                        'type'               => 'channel',
                        'isDefault'          => false,
                        'created_by'         => (int)$user->id,
                        'isPrivate'          => (bool)$conversation->is_private,
                        'is_private'         => (bool)$conversation->is_private,
                        'avatar'             => null,
                        'lastMessage'        => $previewText,
                        'lastMessageSent'    => false,
                        'lastMessageRead'    => true,
                        'time'               => 'Just now',
                        'unread'             => false,
                        'unreadCount'        => 0,
                        'online'             => true,
                        'description'        => $conversation->description,
                        'jobTitle'           => $isPrivate ? 'Private Channel' : 'Team Discussion Channel',
                        'department'         => 'Operations',
                        'role'               => null,
                        'isAdmin'            => true,
                        'isCurrentUserAdmin' => true,
                        'adminIds'           => $adminIds,
                        'memberIds'          => $memberIds,
                    ]
                ]);
            }

            if (!$recipientId) {
                return response()->json(['success' => false, 'message' => 'Recipient ID is required'], 400);
            }

            // Check if conversation already exists
            $conversation = Conversation::whereIn('type', ['dm', 'direct'])
                ->whereHas('members', function ($q) use ($user) {
                    $q->where('account_id', $user->id);
                })
                ->whereHas('members', function ($q) use ($recipientId) {
                    $q->where('account_id', $recipientId);
                })
                ->first();

            if (!$conversation) {
                $recipient = Account::find($recipientId);
                if (!$recipient) {
                    return response()->json(['success' => false, 'message' => 'Recipient not found'], 404);
                }

                $conversation = Conversation::create([
                    'name' => $recipient->fname . ' ' . $recipient->lname,
                    'type' => 'dm',
                    'description' => 'Direct message chat',
                    'status' => 1,
                    'created_by' => $user->id,
                    'is_system' => false,
                ]);

                $conversation->members()->attach([$user->id, $recipient->id]);
            }

            // Standardize output mapping for conversations
            $online = true;
            $jobTitle = 'Staff';
            $department = 'Operations';

            $otherMember = $conversation->members()->where('accounts.id', '!=', $user->id)->first();
            if ($otherMember) {
                $online = true;
                $roleLabel = 'Staff';
                if ((int)$otherMember->role_access === 1 || (int)$otherMember->role_access === 7) {
                    $roleLabel = 'Administrator';
                } elseif ((int)$otherMember->role_access === 2) {
                    $roleLabel = 'Manager';
                } elseif ((int)$otherMember->role_access === 4) {
                    $roleLabel = 'HR Specialist';
                } elseif ((int)$otherMember->role_access === 6) {
                    $roleLabel = 'Payroll Specialist';
                }
                $jobTitle = $roleLabel;
            }

            $avatar = null;
            if ($otherMember && $otherMember->pic) {
                $avatar = asset('assets/images/profile/' . $otherMember->pic);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $conversation->id,
                    'name' => $otherMember ? ($otherMember->fname . ' ' . $otherMember->lname) : $conversation->name,
                    'type' => 'dm',
                    'avatar' => $avatar,
                    'lastMessage' => 'No messages yet',
                    'lastMessageSent' => false,
                    'lastMessageRead' => true,
                    'time' => 'Just now',
                    'unread' => false,
                    'unreadCount' => 0,
                    'online' => $online,
                    'description' => $conversation->description,
                    'jobTitle' => $jobTitle,
                    'department' => $department,
                    'role' => $jobTitle,
                    'other_user_id' => $otherMember ? (int)$otherMember->id : (int)$recipientId,
                    'other_user_name' => $otherMember ? ($otherMember->fname . ' ' . $otherMember->lname) : null,
                    'other_user_avatar' => $avatar,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function joinChannel(Request $request, $id)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            $conversation = Conversation::find($id);
            if (!$conversation) {
                return response()->json(['success' => false, 'message' => 'Channel not found'], 404);
            }

            // Private channels cannot be joined directly
            if ($conversation->type === 'channel' && !empty($conversation->is_private)) {
                return response()->json([
                    'success' => false,
                    'message' => 'This is a private channel. You must be added by a channel administrator.',
                ], 403);
            }

            // Direct messages cannot be joined
            if ($conversation->type === 'direct' || $conversation->type === 'dm') {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot join a direct message.',
                ], 400);
            }

            $exists = DB::table('conversation_members')
                ->where('conversation_id', $conversation->id)
                ->where('account_id', $user->id)
                ->exists();

            // If channel requires admin approval and user is not yet a member
            $requiresApproval = (bool)($conversation->requires_approval ?? false);
            if ($requiresApproval && !$exists) {
                $existingRequest = DB::table('channel_join_requests')
                    ->where('conversation_id', $conversation->id)
                    ->where('account_id', $user->id)
                    ->where('status', 'pending')
                    ->first();

                if (!$existingRequest) {
                    DB::table('channel_join_requests')->updateOrInsert(
                        ['conversation_id' => $conversation->id, 'account_id' => $user->id, 'status' => 'pending'],
                        ['created_at' => now(), 'updated_at' => now()]
                    );
                }

                $conversations = GetConversationsQuery::execute();
                $updatedConv = collect($conversations)->first(fn($c) => (int)($c['id'] ?? 0) === (int)$id);

                return response()->json([
                    'success'                  => true,
                    'requires_approval'        => true,
                    'has_pending_join_request' => true,
                    'message'                  => 'Join request sent. Awaiting channel admin approval.',
                    'data'                     => $updatedConv,
                    'conversation'             => $updatedConv,
                ]);
            }

            if (!$exists) {
                $hasIsAdmin = Schema::hasColumn('conversation_members', 'is_admin');
                $insertData = [
                    'conversation_id' => $conversation->id,
                    'account_id'      => $user->id,
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ];
                if ($hasIsAdmin) {
                    $insertData['is_admin'] = 0;
                }
                UpsertConversationMemberAction::insertRow($insertData);

                // Clean up any pending join request
                try {
                    DB::table('channel_join_requests')
                        ->where('conversation_id', $conversation->id)
                        ->where('account_id', $user->id)
                        ->delete();
                } catch (\Throwable $e) {}

                \App\Actions\Messages\RecordSystemEventAction::execute([
                    'conversation_id' => $conversation->id,
                    'event_type'      => 'member_joined',
                    'actor_id'        => $user->id,
                    'target_user_ids' => [$user->id],
                ]);
            }

            $conversations = GetConversationsQuery::execute();
            $updatedConv = collect($conversations)->first(fn($c) => (int)($c['id'] ?? 0) === (int)$id);

            return response()->json([
                'success'      => true,
                'message'      => 'You have joined #' . $conversation->name,
                'data'         => $updatedConv,
                'conversation' => $updatedConv,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function getJoinRequests(Request $request, $id)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            $conversation = Conversation::find($id);
            if (!$conversation) {
                return response()->json(['success' => false, 'message' => 'Conversation not found'], 404);
            }

            $isCreator = isset($conversation->created_by) && (int)$conversation->created_by === (int)$user->id;
            $isCoAdmin = DB::table('conversation_members')
                ->where('conversation_id', $conversation->id)
                ->where('account_id', $user->id)
                ->where('is_admin', 1)
                ->exists();

            if (!$isCreator && !$isCoAdmin) {
                return response()->json(['success' => false, 'message' => 'Permission denied.'], 403);
            }

            $requests = DB::table('channel_join_requests')
                ->where('conversation_id', $conversation->id)
                ->where('status', 'pending')
                ->orderBy('created_at', 'asc')
                ->get()
                ->map(function ($req) {
                    $acc = AccountDetailVW::find($req->account_id);
                    $name = $acc ? trim(($acc->fname ?? '') . ' ' . ($acc->lname ?? '')) : 'Colleague';
                    if (!$name && $acc) $name = $acc->fullname;
                    return [
                        'id'           => (int)$req->id,
                        'account_id'   => (int)$req->account_id,
                        'name'         => $name ?: 'Colleague',
                        'fname'        => $acc->fname ?? null,
                        'lname'        => $acc->lname ?? null,
                        'nickname'     => $acc->nickname ?? null,
                        'department'   => $acc->unit ?? $acc->department ?? 'Operations',
                        'position'     => $acc->position ?? 'Staff',
                        'avatar'       => $acc && $acc->profile ? asset('assets/images/profile/' . $acc->profile) : null,
                        'status'       => $req->status,
                        'requested_at' => $req->created_at,
                    ];
                });

            return response()->json([
                'success' => true,
                'data'    => $requests,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function approveJoinRequest(Request $request, $id, $requestId)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            $conversation = Conversation::find($id);
            if (!$conversation) {
                return response()->json(['success' => false, 'message' => 'Conversation not found'], 404);
            }

            $isCreator = isset($conversation->created_by) && (int)$conversation->created_by === (int)$user->id;
            $isCoAdmin = DB::table('conversation_members')
                ->where('conversation_id', $conversation->id)
                ->where('account_id', $user->id)
                ->where('is_admin', 1)
                ->exists();

            if (!$isCreator && !$isCoAdmin) {
                return response()->json(['success' => false, 'message' => 'Permission denied.'], 403);
            }

            $joinReq = DB::table('channel_join_requests')->where('id', $requestId)->where('conversation_id', $conversation->id)->first();
            if (!$joinReq) {
                return response()->json(['success' => false, 'message' => 'Join request not found.'], 404);
            }

            $targetAccountId = (int)$joinReq->account_id;

            // channel_join_requests is unique on (conversation, account, status), so an earlier row with this
            // same outcome for the account (approved, left, asked again) must go before this one can take it.
            // The member row comes first and everything commits together; the event is recorded after.
            $added = DB::transaction(function () use ($conversation, $requestId, $targetAccountId, $user) {
                DB::table('channel_join_requests')
                    ->where('conversation_id', $conversation->id)
                    ->where('account_id', $targetAccountId)
                    ->where('status', 'approved')
                    ->where('id', '!=', $requestId)
                    ->delete();

                $alreadyMember = DB::table('conversation_members')
                    ->where('conversation_id', $conversation->id)
                    ->where('account_id', $targetAccountId)
                    ->exists();

                if (!$alreadyMember) {
                    $hasIsAdmin = Schema::hasColumn('conversation_members', 'is_admin');
                    $insertData = [
                        'conversation_id' => $conversation->id,
                        'account_id'      => $targetAccountId,
                        'created_at'      => now(),
                        'updated_at'      => now(),
                    ];
                    if ($hasIsAdmin) {
                        $insertData['is_admin'] = 0;
                    }
                    UpsertConversationMemberAction::insertRow($insertData);
                }

                DB::table('channel_join_requests')->where('id', $requestId)->update([
                    'status'      => 'approved',
                    'reviewed_by' => $user->id,
                    'reviewed_at' => now(),
                    'updated_at'  => now(),
                ]);

                return !$alreadyMember;
            });

            if ($added) {
                RecordSystemEventAction::execute([
                    'conversation_id' => $conversation->id,
                    'event_type'      => 'member_joined',
                    'actor_id'        => $targetAccountId,
                    'target_user_ids' => [$targetAccountId],
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Join request approved.',
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function declineJoinRequest(Request $request, $id, $requestId)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            $conversation = Conversation::find($id);
            if (!$conversation) {
                return response()->json(['success' => false, 'message' => 'Conversation not found'], 404);
            }

            $isCreator = isset($conversation->created_by) && (int)$conversation->created_by === (int)$user->id;
            $isCoAdmin = DB::table('conversation_members')
                ->where('conversation_id', $conversation->id)
                ->where('account_id', $user->id)
                ->where('is_admin', 1)
                ->exists();

            if (!$isCreator && !$isCoAdmin) {
                return response()->json(['success' => false, 'message' => 'Permission denied.'], 403);
            }

            $joinReq = DB::table('channel_join_requests')->where('id', $requestId)->where('conversation_id', $conversation->id)->first();
            if (!$joinReq) {
                return response()->json(['success' => false, 'message' => 'Join request not found.'], 404);
            }

            // Unique on (conversation, account, status): an earlier decline of the same account must not block this one.
            DB::transaction(function () use ($conversation, $requestId, $joinReq, $user) {
                DB::table('channel_join_requests')
                    ->where('conversation_id', $conversation->id)
                    ->where('account_id', $joinReq->account_id)
                    ->where('status', 'declined')
                    ->where('id', '!=', $requestId)
                    ->delete();

                DB::table('channel_join_requests')->where('id', $requestId)->update([
                    'status'      => 'declined',
                    'reviewed_by' => $user->id,
                    'reviewed_at' => now(),
                    'updated_at'  => now(),
                ]);
            });

            return response()->json([
                'success' => true,
                'message' => 'Join request declined.',
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function updateConversation(Request $request, $id)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            $conversation = Conversation::find($id);
            if (!$conversation) {
                return response()->json(['success' => false, 'message' => 'Conversation not found'], 404);
            }

            // Check if this is a default system channel (#General or is_system = true)
            $isSystemChannel = (bool)($conversation->is_system ?? false) || 
                (int)$conversation->id === 1 || 
                strtolower(trim($conversation->name)) === 'general';

            $isAdminRole = in_array((int)($user->role_access ?? 0), [1, 2]);
            $isCreator = isset($conversation->created_by) && (int)$conversation->created_by === (int)$user->id;

            $memberPivot = null;
            $isMember = false;
            $isCoAdmin = false;
            if (Schema::hasColumn('conversation_members', 'is_admin')) {
                $memberPivot = DB::table('conversation_members')
                    ->where('conversation_id', $conversation->id)
                    ->where('account_id', $user->id)
                    ->first();
                if ($memberPivot) {
                    $isMember = true;
                    if (!empty($memberPivot->is_admin)) {
                        $isCoAdmin = true;
                    }
                }
            } else {
                $isMember = DB::table('conversation_members')
                    ->where('conversation_id', $conversation->id)
                    ->where('account_id', $user->id)
                    ->exists();
            }

            if ($isSystemChannel && !$isAdminRole) {
                return response()->json([
                    'success' => false,
                    'message' => 'Default system channels can only be modified by system administrators.'
                ], 403);
            }

            if (!$isSystemChannel && !$isCreator && !$isCoAdmin && !$isAdminRole && !(empty($conversation->created_by) && $isMember)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Permission denied. Only channel creator, co-admins, or members can manage channel details.'
                ], 403);
            }

            $oldName = $conversation->name;
            $oldDescription = $conversation->description;

            $updateData = [];
            if ($request->filled('name')) {
                $updateData['name'] = trim($request->input('name'));
            }
            if ($request->has('description')) {
                $updateData['description'] = $request->input('description');
            }
            if ($request->has('avatar')) {
                $updateData['avatar'] = $request->input('avatar');
            }
            if ($request->has('is_private') || $request->has('privacy')) {
                $updateData['is_private'] = $request->boolean('is_private') || $request->input('privacy') === 'private';
            }
            if ($request->has('requires_approval') || $request->has('requiresApproval')) {
                $updateData['requires_approval'] = $request->boolean('requires_approval') || $request->boolean('requiresApproval');
            }

            if (!empty($updateData)) {
                $conversation->update($updateData);

                // Record channel_renamed system event if name actually changed
                if (isset($updateData['name']) && $updateData['name'] !== $oldName) {
                    RecordSystemEventAction::execute([
                        'conversation_id' => $conversation->id,
                        'event_type'      => 'channel_renamed',
                        'actor_id'        => $user->id,
                        'metadata'        => [
                            'old_name' => $oldName,
                            'new_name' => $updateData['name'],
                        ],
                    ]);
                }

                // Record channel_description_changed system event if description actually changed
                if (isset($updateData['description']) && $updateData['description'] !== $oldDescription) {
                    RecordSystemEventAction::execute([
                        'conversation_id' => $conversation->id,
                        'event_type'      => 'channel_description_changed',
                        'actor_id'        => $user->id,
                        'metadata'        => [
                            'old_description' => $oldDescription,
                            'new_description' => $updateData['description'],
                        ],
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Channel updated successfully',
                'data' => [
                    'id'                => $conversation->id,
                    'name'              => $conversation->name,
                    'type'              => $conversation->type,
                    'avatar'            => $conversation->avatar,
                    'description'       => $conversation->description,
                    'isPrivate'         => (bool)$conversation->is_private,
                    'is_private'        => (bool)$conversation->is_private,
                    'requires_approval' => (bool)$conversation->requires_approval,
                    'requiresApproval'  => (bool)$conversation->requires_approval,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getEmployeeProfile(Request $request, $id)
    {
        try {
            $employee = AccountDetailVW::find($id);
            if (!$employee) {
                $acc = Account::find($id);
                if (!$acc) {
                    return response()->json(['success' => false, 'message' => 'Employee profile not found'], 404);
                }
                $employee = (object)[
                    'fullname'       => $acc->fname . ' ' . $acc->lname,
                    'position'       => 'Staff',
                    'unit'           => 'Operations',
                    'unit_id'        => null,
                    'pos_id'         => null,
                    'email'          => $acc->email,
                    'contact_number' => $acc->cnumber ?? $acc->pnumber ?? null,
                ];
            }

            // --- Employment Status ---
            $jobRecord = \DB::table('accountjob')
                ->where('idacct', $id)
                ->select('empstat')
                ->first();

            $empStatusLabel = 'Active';
            if ($jobRecord && $jobRecord->empstat) {
                $statusRow = \DB::table('employee_status')
                    ->where('id', $jobRecord->empstat)
                    ->value('type');
                if ($statusRow) {
                    $empStatusLabel = $statusRow;
                }
            }

            // --- Direct Supervisor ---
            // Find the approver matrix for this employee's unit + position
            $unitId = $employee->unit_id ?? null;
            $posId  = $employee->pos_id  ?? null;
            $supervisor = null;

            if ($unitId) {
                // Find matrix rows for this unit
                $matrices = \DB::table('approver_matrix')
                    ->where('unitid', $unitId)
                    ->where('status', 1)
                    ->pluck('id');

                // If posId available, narrow to matrix whose posid JSON contains this position
                if ($posId && $matrices->isNotEmpty()) {
                    $narrowed = \DB::table('approver_matrix')
                        ->where('unitid', $unitId)
                        ->where('status', 1)
                        ->whereRaw('JSON_CONTAINS(posid, ?)', [json_encode($posId)])
                        ->pluck('id');
                    if ($narrowed->isNotEmpty()) {
                        $matrices = $narrowed;
                    }
                }

                if ($matrices->isNotEmpty()) {
                    // First approver (sort = 1) of the matched matrix
                    $approverAcctId = \DB::table('approver_list')
                        ->whereIn('approver_matrix_id', $matrices)
                        ->where('status', 1)
                        ->orderBy('sort')
                        ->value('idacct');

                    if ($approverAcctId) {
                        $approverDetail = AccountDetailVW::find($approverAcctId);
                        if ($approverDetail) {
                            $supervisor = trim($approverDetail->fullname)
                                . ' (' . ucwords(strtolower($approverDetail->position ?? 'Supervisor')) . ')';
                        }
                    }
                }
            }

            $avatarColors = ['purple', 'blue', 'green', 'orange', 'teal', 'pink', 'indigo'];
            $avatarColor  = $avatarColors[$id % count($avatarColors)];

            return response()->json([
                'success' => true,
                'data' => [
                    'name'             => $employee->fullname,
                    'jobTitle'         => $employee->position ?? 'Staff',
                    'department'       => $employee->unit ?? 'Operations',
                    'employmentStatus' => $empStatusLabel,
                    'email'            => $employee->email,
                    'phone'            => $employee->contact_number ?? null,
                    'reportingManager' => $supervisor,
                    'avatarColor'      => $avatarColor,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    public function toggleReaction(Request $request, $conversationId, $messageId)
    {
        try {
            // AC-41: block inactive users from reacting in General.
            if ($denied = $this->checkSystemChannelAccess($conversationId)) return $denied;

            $result = ToggleReactionHandler::execute([
                'conversation_id' => $conversationId,
                'message_id'      => $messageId,
                'emoji'           => $request->input('emoji', ''),
            ]);

            return response()->json([
                'success'   => true,
                'reactions' => $result['reactions'],
                'version'   => $result['version'],
            ]);
        } catch (\Throwable $e) {
            $status = ($e->getCode() >= 400 && $e->getCode() < 600) ? $e->getCode() : 500;
            // A refused or bad request is not a server failure worth an error log
            if ($status === 500) {
                Log::error('[MessagesController::toggleReaction] Failed to toggle reaction: ' . $e->getMessage(), [
                    'conversation_id' => $conversationId,
                    'message_id'      => $messageId,
                    'emoji'           => $request->input('emoji'),
                    'exception'       => $e,
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], $status);
        }
    }

    public function togglePin(Request $request, $conversationId, $messageId)
    {
        try {
            if ($denied = $this->checkSystemChannelAccess($conversationId)) return $denied;

            $data = TogglePinMessageHandler::execute([
                'conversation_id' => $conversationId,
                'message_id'      => $messageId,
            ]);

            return response()->json([
                'success' => true,
                'data'    => $data,
            ]);
        } catch (\Throwable $e) {
            $status = ($e->getCode() >= 400 && $e->getCode() < 600) ? $e->getCode() : 500;
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], $status);
        }
    }

    public function getPinnedMessages(Request $request, $conversationId)
    {
        try {
            if ($denied = $this->checkSystemChannelAccess($conversationId)) return $denied;

            $data = GetPinnedMessagesQuery::execute([
                'conversation_id' => $conversationId,
            ]);

            return response()->json([
                'success' => true,
                'data'    => $data,
            ]);
        } catch (\Throwable $e) {
            $status = ($e->getCode() >= 400 && $e->getCode() < 600) ? $e->getCode() : 500;
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], $status);
        }
    }

    public function editMessage(Request $request, $conversationId, $messageId)
    {
        try {
            // AC-34 (write guard): inactive users cannot edit messages in General.
            if ($denied = $this->checkSystemChannelAccess($conversationId)) return $denied;

            $data = \App\Handlers\Messages\EditMessageHandler::execute([
                'conversation_id' => $conversationId,
                'message_id'      => $messageId,
                'text'            => $request->input('text', ''),
                'mentions'        => $request->input('mentions', []),
            ]);

            return response()->json([
                'success' => true,
                'data'    => $data,
            ]);
        } catch (\Exception $e) {
            $status = ($e->getCode() >= 400 && $e->getCode() < 600) ? $e->getCode() : 500;
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], $status);
        }
    }

    public function deleteMessage(Request $request, $conversationId, $messageId)
    {
        try {
            // AC-34 (write guard): inactive users cannot delete messages in General.
            if ($denied = $this->checkSystemChannelAccess($conversationId)) return $denied;

            $data = \App\Handlers\Messages\DeleteMessageHandler::execute([
                'conversation_id' => $conversationId,
                'message_id'      => $messageId,
            ]);

            return response()->json([
                'success' => true,
                'data'    => $data,
            ]);
        } catch (\Exception $e) {
            $status = ($e->getCode() >= 400 && $e->getCode() < 600) ? $e->getCode() : 500;
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], $status);
        }
    }

    public function uploadAttachment(Request $request)
    {
        try {
            // 1. Check if post_max_size was exceeded (PHP empties $_FILES and $_POST when payload exceeds post_max_size)
            $contentLength = (int) ($request->header('Content-Length') ?? 0);
            if (empty($_FILES) && empty($_POST) && $contentLength > 0) {
                $postMax = ini_get('post_max_size');
                return response()->json([
                    'success' => false,
                    'message' => "The uploaded file exceeds the server post_max_size limit ({$postMax}).",
                ], 422);
            }

            // 2. Check if file has an upload error code before validation
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                if (!$file->isValid()) {
                    $uploadMax = ini_get('upload_max_filesize');
                    return response()->json([
                        'success' => false,
                        'message' => 'Upload failed: ' . $file->getErrorMessage() . " (upload_max_filesize is {$uploadMax})",
                    ], 422);
                }
            } elseif (isset($_FILES['file']['error']) && $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
                $errCode = $_FILES['file']['error'];
                $uploadMax = ini_get('upload_max_filesize');
                return response()->json([
                    'success' => false,
                    'message' => "Upload error code {$errCode}. (upload_max_filesize is {$uploadMax})",
                ], 422);
            }

            $request->validate([
                'file' => [
                    'required',
                    'file',
                    'max:102400',
                    'mimetypes:' . implode(',', \App\Handlers\Messages\UploadAttachmentHandler::allowedMimeTypes()),
                ],
            ], [
                'file.mimetypes' => 'This file type is not allowed.',
            ]);

            $result = \App\Handlers\Messages\UploadAttachmentHandler::execute([
                'file' => $request->file('file'),
                'type' => $request->input('type'),
            ]);

            return response()->json([
                'success' => true,
                'data'    => $result,
            ]);
        } catch (\Illuminate\Validation\ValidationException $ve) {
            return response()->json([
                'success' => false,
                'message' => $ve->getMessage(),
                'errors'  => $ve->errors(),
            ], 422);
        } catch (\Exception $e) {
            $status = ($e->getCode() >= 400 && $e->getCode() < 600) ? $e->getCode() : 500;
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], $status);
        }
    }

    public function getLinkPreview(Request $request)
    {
        try {
            $url = $request->query('url') ?: $request->input('url');
            $result = \App\Queries\Messages\GetLinkPreviewQuery::execute([
                'url' => $url,
            ]);

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function updateTicketStatus(Request $request, $conversationId, $messageId)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            // AC-75: an inactive account cannot act on a System channel's messages.
            if ($denied = $this->checkSystemChannelAccess($conversationId)) return $denied;

            if (!Conversation::isVisibleTo($conversationId, $user)) {
                return response()->json(['success' => false, 'message' => 'Conversation not found'], 404);
            }

            // Only a real decision: any other word used to be written to the application as a decline.
            $status = ucfirst(strtolower((string) $request->input('status', 'Approved')));
            if (!in_array($status, ['Approved', 'Declined'], true)) {
                return response()->json(['success' => false, 'message' => 'Status must be Approved or Declined.'], 422);
            }
            $statusColor = $request->input('status_color', $status === 'Approved' ? 'success' : 'error');

            $message = \App\Models\Message::where('conversation_id', $conversationId)
                ->where('id', $messageId)
                ->first();

            if (!$message) {
                return response()->json(['success' => false, 'message' => 'Message not found'], 404);
            }

            // The card and the HR application change together, and only the application's current
            // approver may change either - the rule the manager portal enforces. The application is
            // matched by its exact document number, never by a number pulled out of the ticket id.
            $docnumber = $message->linked_ticket_id;
            $appRecord = ProcessApprovalDecisionHandler::findByDocnumber($docnumber);

            if (!$appRecord) {
                return response()->json(['success' => false, 'message' => 'Application not found.'], 404);
            }

            if (!IsCurrentApproverAction::execute(['application' => $appRecord, 'account_id' => (int) $user->id])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Only the approver of this application can change its status.',
                ], 403);
            }

            // The application is decided by the same handler as the manager portal (one transaction, a row
            // lock, the roster / pay-period lock, one approval tier at a time), and the card follows what
            // became of the application: it only reads Approved or Declined once the application does.
            try {
                $cardStatus = DB::transaction(function () use ($appRecord, $user, $status, $statusColor, $request, $message) {
                    ProcessApprovalDecisionHandler::execute([
                        'model_class'   => get_class($appRecord),
                        'alias'         => ProcessApprovalDecisionHandler::aliasFor($appRecord),
                        'id'            => $appRecord->getKey(),
                        'user_id'       => (int) $user->id,
                        'status'        => $status === 'Approved' ? 1 : 2,
                        'cancel_reason' => $request->input('reason', 'Declined via mobile conversation'),
                    ]);

                    $resulting = (int) $appRecord->fresh()->status;
                    $cardStatus = $resulting === 1 ? 'Approved' : ($resulting === 2 ? 'Declined' : null);

                    if ($cardStatus !== null) {
                        $color = $cardStatus === $status ? $statusColor : ($cardStatus === 'Approved' ? 'success' : 'error');
                        $message->linked_ticket_status = $cardStatus;
                        $message->linked_ticket_status_color = $color;
                        if ($message->linked_ticket_data && is_array($message->linked_ticket_data)) {
                            $ticketData = $message->linked_ticket_data;
                            $ticketData['status'] = $cardStatus;
                            $ticketData['statusColor'] = $color;
                            $ticketData['status_color'] = $color;
                            $message->linked_ticket_data = $ticketData;
                        }
                        $message->save();
                    }

                    return $cardStatus;
                });
            } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
                $payload = json_decode($e->getResponse()->getContent(), true);

                return response()->json([
                    'success' => false,
                    'message' => $payload['message'] ?? 'The request could not be processed.',
                ], $e->getResponse()->getStatusCode());
            }

            $fullTicket = array_merge(
                is_array($message->linked_ticket_data) ? $message->linked_ticket_data : [],
                [
                    'id'          => $message->linked_ticket_id,
                    'type'        => $message->linked_ticket_type,
                    'title'       => $message->linked_ticket_title,
                    'status'      => $message->linked_ticket_status,
                    'statusColor' => $message->linked_ticket_status_color,
                ]
            );

            return response()->json([
                'success' => true,
                'data'    => [
                    'message_id'                 => $message->id,
                    'linked_ticket_id'           => $message->linked_ticket_id,
                    'linked_ticket_type'         => $message->linked_ticket_type,
                    'linked_ticket_title'        => $message->linked_ticket_title,
                    'linked_ticket_status'       => $message->linked_ticket_status,
                    'linked_ticket_status_color' => $message->linked_ticket_status_color,
                    'linkedTicket'               => $fullTicket,
                    'linked_ticket'              => $fullTicket,
                ],
                'message' => $cardStatus !== null
                    ? "Application request marked as {$cardStatus}"
                    : 'Your approval was recorded. The request is waiting for the next approver.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function getConversationMembers(Request $request, $id)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            $conversation = Conversation::visibleTo($user)->find($id);
            if (!$conversation) {
                return response()->json(['success' => false, 'message' => 'Conversation not found'], 404);
            }

            $page = max(1, (int)$request->input('page', 1));
            $limit = max(1, min(100, (int)$request->input('limit', (int)$request->input('per_page', 30))));
            $search = trim((string)$request->input('search', ''));

            // General and Announcement channels: every active company employee has access, so there
            // is no member list to return - only how many people that is.
            if ($conversation->is_system) {
                $memberCount = Account::where('status', 1)->count();

                return response()->json([
                    'success'      => true,
                    'is_system'    => true,
                    'member_count' => $memberCount,
                    'members'      => [],
                    'data'         => [
                        'conversationId'      => $conversation->id,
                        'conversationName'    => $conversation->name,
                        'conversationType'    => $conversation->type,
                        'isSystemChannel'     => true,
                        'isCurrentUserAdmin'  => false,
                        'page'                => 1,
                        'limit'               => $limit,
                        'hasMore'             => false,
                        'has_more'            => false,
                        'totalMembers'        => $memberCount,
                        'member_count'        => $memberCount,
                        'members'             => [],
                        'description'         => $conversation->description ?: 'Team collaboration and discussion channel',
                    ],
                    'message'      => 'General is a company-wide channel. All active employees have access.',
                ]);
            }

            // Null for a public-channel viewer who has not taken part yet
            $currentUserMember = DB::table('conversation_members')
                ->where('conversation_id', $conversation->id)
                ->where('account_id', $user->id)
                ->first();

            try {
                $hasIsAdmin = Schema::hasColumn('conversation_members', 'is_admin');
            } catch (\Throwable $e) {
                $hasIsAdmin = false;
            }

            try {
                $hasCreatedBy = Schema::hasColumn('conversations', 'created_by');
            } catch (\Throwable $e) {
                $hasCreatedBy = false;
            }

            $isDefault = (bool)($conversation->is_system ?? false) || 
                (int)$conversation->id === 1 || 
                strtolower(trim($conversation->name)) === 'general';

            $isCurrentUserAdmin = false;
            if (!$isDefault) {
                if ($hasCreatedBy && isset($conversation->created_by) && (int)$conversation->created_by === (int)$user->id) {
                    $isCurrentUserAdmin = true;
                } elseif ($hasIsAdmin && isset($currentUserMember->is_admin) && $currentUserMember->is_admin) {
                    $isCurrentUserAdmin = true;
                } elseif (empty($conversation->created_by) && in_array((int)($user->role_access ?? 0), [1, 2])) {
                    $isCurrentUserAdmin = true;
                }
            }

            $query = DB::table('conversation_members as cm')
                ->where('cm.conversation_id', $conversation->id);

            if (!empty($search)) {
                $query->join('accounts as a', 'a.id', '=', 'cm.account_id')
                    ->where(function ($q) use ($search) {
                        $q->where('a.fname', 'like', "%{$search}%")
                          ->orWhere('a.lname', 'like', "%{$search}%")
                          ->orWhere('a.nickname', 'like', "%{$search}%");
                    });
            }

            $totalCount = $query->count();

            $memberRecords = $query
                ->select('cm.*')
                ->offset(($page - 1) * $limit)
                ->limit($limit)
                ->get()
                ->keyBy('account_id');

            $memberAccountIds = $memberRecords->keys()->all();

            $accountDetails = AccountDetailVW::whereIn('id', $memberAccountIds)
                ->get()
                ->keyBy('id');

            $accounts = Account::whereIn('id', $memberAccountIds)->get()->keyBy('id');

            $members = [];
            foreach ($memberAccountIds as $accId) {
                $record = $memberRecords[$accId];
                $detail = $accountDetails->get($accId);
                $account = $accounts->get($accId);

                $name = $detail ? $detail->fullname : ($account ? ($account->fname . ' ' . $account->lname) : 'Member #' . $accId);
                $avatar = null;
                if ($detail && $detail->profile) {
                    $avatar = asset('assets/images/profile/' . $detail->profile);
                } elseif ($account && $account->pic) {
                    $avatar = asset('assets/images/profile/' . $account->pic);
                }

                $jobTitle = $detail ? ($detail->position ?? 'Staff') : 'Staff';
                $department = $detail ? ($detail->unit ?? 'Operations') : 'Operations';

                $isCreator = (!$isDefault && $hasCreatedBy && isset($conversation->created_by) && (int)$conversation->created_by === (int)$accId);
                $isCoAdmin = (!$isDefault && $hasIsAdmin && isset($record->is_admin) && (bool)$record->is_admin && !$isCreator);
                $isAdmin = $isCreator || $isCoAdmin;

                $roleTitle = 'Member';
                if ($isCreator) {
                    $roleTitle = 'Lead Admin';
                } elseif ($isCoAdmin) {
                    $roleTitle = 'Co-Admin';
                }

                $members[] = [
                    'id'            => (int)$accId,
                    'name'          => $name,
                    'avatar'        => $avatar,
                    'jobTitle'      => $jobTitle,
                    'department'    => $department,
                    'role'          => $roleTitle,
                    'isAdmin'       => (bool)$isAdmin,
                    'isCreator'     => (bool)$isCreator,
                    'isCoAdmin'     => (bool)$isCoAdmin,
                    'isCurrentUser' => ((int)$accId === (int)$user->id),
                    'online'        => true,
                ];
            }

            if ($page === 1) {
                usort($members, function ($a, $b) {
                    if ($a['isCurrentUser']) return -1;
                    if ($b['isCurrentUser']) return 1;
                    if ($a['isAdmin'] !== $b['isAdmin']) return $a['isAdmin'] ? -1 : 1;
                    return strcasecmp($a['name'], $b['name']);
                });
            }

            $hasMore = ($page * $limit) < $totalCount;

            return response()->json([
                'success' => true,
                'data' => [
                    'conversationId'     => $conversation->id,
                    'conversationName'   => $conversation->name,
                    'conversationType'   => $conversation->type,
                    'description'        => $conversation->description,
                    'isCurrentUserAdmin' => (bool)$isCurrentUserAdmin,
                    'page'               => $page,
                    'limit'              => $limit,
                    'hasMore'            => $hasMore,
                    'has_more'           => $hasMore,
                    'totalMembers'       => $totalCount,
                    'members'            => $members,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function removeConversationMember(Request $request, $id, $memberId)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            $conversation = Conversation::find($id);
            if (!$conversation) {
                return response()->json(['success' => false, 'message' => 'Conversation not found'], 404);
            }

            // Members, roles and dropping are channel features: a direct message belongs to its two people,
            // and one of them must not be able to add a third person to it or delete it for both.
            if ($conversation->type !== 'channel') {
                return response()->json(['success' => false, 'message' => 'This is only available for channels.'], 403);
            }

            // AC-36: Member management is disabled for system channels.
            if ($conversation->is_system) {
                return response()->json([
                    'success' => false,
                    'message' => 'Member management is disabled for system channels.',
                ], 403);
            }

            $currentUserMember = DB::table('conversation_members')
                ->where('conversation_id', $conversation->id)
                ->where('account_id', $user->id)
                ->first();

            if (!$currentUserMember) {
                return response()->json(['success' => false, 'message' => 'Unauthorized access to conversation'], 403);
            }

            try {
                $hasIsAdmin = Schema::hasColumn('conversation_members', 'is_admin');
            } catch (\Throwable $e) {
                $hasIsAdmin = false;
            }

            try {
                $hasCreatedBy = Schema::hasColumn('conversations', 'created_by');
            } catch (\Throwable $e) {
                $hasCreatedBy = false;
            }

            $isCurrentUserAdmin = false;
            if ($hasIsAdmin && isset($currentUserMember->is_admin) && $currentUserMember->is_admin) {
                $isCurrentUserAdmin = true;
            } elseif ($hasCreatedBy && isset($conversation->created_by) && (int)$conversation->created_by === (int)$user->id) {
                $isCurrentUserAdmin = true;
            }

            $targetMemberId = (int)$memberId;
            $isSelf = ((int)$user->id === $targetMemberId);

            // Permission rule:
            // Only channel creator or co-admins can remove other members (never role_access)!
            if (!$isSelf && !$isCurrentUserAdmin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Permission denied. Only channel creator or co-admins can remove members.'
                ], 403);
            }

            $targetMember = DB::table('conversation_members')
                ->where('conversation_id', $conversation->id)
                ->where('account_id', $targetMemberId)
                ->first();

            if (!$targetMember) {
                return response()->json(['success' => false, 'message' => 'Member not found in this group'], 404);
            }

            // Lead Admin Leave Guard:
            // If the user leaving is the Lead Admin (created_by), they cannot leave unless there is at least one other admin.
            // When leaving, the 1st admin automatically succeeds as the new Lead Admin!
            if ($isSelf && $hasCreatedBy && isset($conversation->created_by) && (int)$conversation->created_by === (int)$user->id) {
                $otherAdmin = DB::table('conversation_members')
                    ->where('conversation_id', $conversation->id)
                    ->where('account_id', '!=', $user->id)
                    ->where('is_admin', 1)
                    ->orderBy('id', 'asc')
                    ->first();

                if (!$otherAdmin) {
                    return response()->json([
                        'success' => false,
                        'message' => 'As the Lead Admin, you cannot leave this channel without setting at least one Co-Admin to take over leadership. Please assign a Co-Admin first, or drop/archive the channel.',
                    ], 400);
                }

                // 1st admin becomes the new Lead Admin!
                $newLeadAdminId = (int)$otherAdmin->account_id;
                $conversation->created_by = $newLeadAdminId;
                $conversation->save();

                try {
                    $newLeadUser = DB::table('accounts')->where('id', $newLeadAdminId)->first();
                    $newLeadName = $newLeadUser ? trim($newLeadUser->fname . ' ' . $newLeadUser->lname) : 'A co-admin';
                    $oldLeadName = trim($user->fname . ' ' . $user->lname);
                    Message::create([
                        'conversation_id' => $conversation->id,
                        'sender_id'       => $user->id,
                        'text'            => "👑 {$oldLeadName} left the channel. {$newLeadName} is now the Lead Admin.",
                        'created_at'      => now(),
                    ]);
                } catch (\Throwable $e) {}
            }

            DB::table('conversation_members')
                ->where('conversation_id', $conversation->id)
                ->where('account_id', $targetMemberId)
                ->delete();

            // Record member_left (self) or member_removed (by actor) system event
            RecordSystemEventAction::execute([
                'conversation_id' => $conversation->id,
                'event_type'      => $isSelf ? 'member_left' : 'member_removed',
                'actor_id'        => $user->id,
                'target_user_ids' => [$targetMemberId],
            ]);

            return response()->json([
                'success'         => true,
                'message'         => $isSelf ? 'You have left the group.' : 'Member removed successfully.',
                'removedMemberId' => $targetMemberId,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function addConversationMembers(Request $request, $id)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            $conversation = Conversation::find($id);
            if (!$conversation) {
                return response()->json(['success' => false, 'message' => 'Conversation not found'], 404);
            }

            // Members, roles and dropping are channel features: a direct message belongs to its two people,
            // and one of them must not be able to add a third person to it or delete it for both.
            if ($conversation->type !== 'channel') {
                return response()->json(['success' => false, 'message' => 'This is only available for channels.'], 403);
            }

            $memberIds = $request->input('member_ids', []);
            if (empty($memberIds)) {
                return response()->json(['success' => false, 'message' => 'No members selected'], 400);
            }

            // Verify caller has admin permission (creator or co-admin ONLY, never role_access)
            $currentUserMember = DB::table('conversation_members')
                ->where('conversation_id', $conversation->id)
                ->where('account_id', $user->id)
                ->first();

            $isCurrentUserAdmin = false;
            if (Schema::hasColumn('conversation_members', 'is_admin') && $currentUserMember && !empty($currentUserMember->is_admin)) {
                $isCurrentUserAdmin = true;
            } elseif (Schema::hasColumn('conversations', 'created_by') && isset($conversation->created_by) && (int)$conversation->created_by === (int)$user->id) {
                $isCurrentUserAdmin = true;
            }

            if (!$isCurrentUserAdmin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Permission denied. Only channel creator or co-admins can add members.'
                ], 403);
            }

            try {
                $hasIsAdmin = Schema::hasColumn('conversation_members', 'is_admin');
            } catch (\Throwable $e) {
                $hasIsAdmin = false;
            }

            $actuallyAddedIds = [];

            foreach ($memberIds as $mId) {
                $exists = DB::table('conversation_members')
                    ->where('conversation_id', $conversation->id)
                    ->where('account_id', (int)$mId)
                    ->exists();

                if (!$exists) {
                    $insertData = [
                        'conversation_id' => $conversation->id,
                        'account_id'      => (int)$mId,
                        'created_at'      => now(),
                        'updated_at'      => now(),
                    ];
                    if ($hasIsAdmin) {
                        $insertData['is_admin'] = 0; // Newly added members are normal members
                    }
                    UpsertConversationMemberAction::insertRow($insertData);
                    $actuallyAddedIds[] = (int)$mId;
                }
            }

            // Record member_joined (self-join) or member_added (by actor) system event
            if (!empty($actuallyAddedIds)) {
                $isSelfJoin = (count($actuallyAddedIds) === 1 && (int)$actuallyAddedIds[0] === (int)$user->id);
                RecordSystemEventAction::execute([
                    'conversation_id' => $conversation->id,
                    'event_type'      => $isSelfJoin ? 'member_joined' : 'member_added',
                    'actor_id'        => $user->id,
                    'target_user_ids' => $actuallyAddedIds,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Members added successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function updateMemberRole(Request $request, $id, $memberId)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            $conversation = Conversation::find($id);
            if (!$conversation) {
                return response()->json(['success' => false, 'message' => 'Conversation not found'], 404);
            }

            // Members, roles and dropping are channel features: a direct message belongs to its two people,
            // and one of them must not be able to add a third person to it or delete it for both.
            if ($conversation->type !== 'channel') {
                return response()->json(['success' => false, 'message' => 'This is only available for channels.'], 403);
            }

            // Verify caller has admin permission
            $currentUserMember = DB::table('conversation_members')
                ->where('conversation_id', $conversation->id)
                ->where('account_id', $user->id)
                ->first();

            $isCurrentUserAdmin = false;
            if (Schema::hasColumn('conversation_members', 'is_admin') && $currentUserMember && !empty($currentUserMember->is_admin)) {
                $isCurrentUserAdmin = true;
            } elseif (Schema::hasColumn('conversations', 'created_by') && isset($conversation->created_by) && (int)$conversation->created_by === (int)$user->id) {
                $isCurrentUserAdmin = true;
            }

            if (!$isCurrentUserAdmin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Permission denied. Only channel admins can assign co-admins.'
                ], 403);
            }

            $targetMemberId = (int)$memberId;

            // Cannot modify creator's role
            if (Schema::hasColumn('conversations', 'created_by') && isset($conversation->created_by) && (int)$conversation->created_by === $targetMemberId) {
                return response()->json([
                    'success' => false,
                    'message' => 'The channel creator is the lead admin and their role cannot be changed.'
                ], 400);
            }

            $targetMember = DB::table('conversation_members')
                ->where('conversation_id', $conversation->id)
                ->where('account_id', $targetMemberId)
                ->first();

            if (!$targetMember) {
                return response()->json(['success' => false, 'message' => 'Member not found in this channel'], 404);
            }

            $isAdmin = $request->boolean('is_admin') || in_array(strtolower($request->input('role', '')), ['admin', 'co-admin']);

            if (Schema::hasColumn('conversation_members', 'is_admin')) {
                DB::table('conversation_members')
                    ->where('conversation_id', $conversation->id)
                    ->where('account_id', $targetMemberId)
                    ->update([
                        'is_admin'   => $isAdmin ? 1 : 0,
                        'updated_at' => now(),
                    ]);
            }

            // Record member_promoted or member_demoted system event
            RecordSystemEventAction::execute([
                'conversation_id' => $conversation->id,
                'event_type'      => $isAdmin ? 'member_promoted' : 'member_demoted',
                'actor_id'        => $user->id,
                'target_user_ids' => [$targetMemberId],
            ]);

            return response()->json([
                'success' => true,
                'message' => $isAdmin ? 'Member promoted to Co-Admin.' : 'Member role reverted to Member.',
                'data' => [
                    'conversationId' => (int)$conversation->id,
                    'memberId'       => $targetMemberId,
                    'isAdmin'        => (bool)$isAdmin,
                    'role'           => $isAdmin ? 'Co-Admin' : 'Member',
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function archiveConversation(Request $request, $id)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            $conversation = Conversation::find($id);
            if (!$conversation) {
                return response()->json(['success' => false, 'message' => 'Conversation not found'], 404);
            }

            // Direct Message (DM) archiving: any member can archive
            if ($conversation->type === 'dm') {
                $isMember = $conversation->members()->where('account_id', $user->id)->exists();
                if (!$isMember) {
                    return response()->json(['success' => false, 'message' => 'Permission denied.'], 403);
                }

                $currentArchived = (bool)($conversation->is_archived ?? false);
                $conversation->is_archived = !$currentArchived;
                $conversation->save();

                $statusText = $conversation->is_archived ? 'archived' : 'unarchived';
                return response()->json([
                    'success'     => true,
                    'message'     => "Conversation has been {$statusText}.",
                    'is_archived' => (bool)$conversation->is_archived,
                    'data'        => [
                        'id'          => (int)$conversation->id,
                        'is_archived' => (bool)$conversation->is_archived,
                        'isArchived'  => (bool)$conversation->is_archived,
                    ]
                ]);
            }

            // Default channels cannot be archived
            if (empty($conversation->created_by) || (int)$conversation->id <= 6) {
                return response()->json([
                    'success' => false,
                    'message' => 'Default company channels cannot be archived.'
                ], 400);
            }

            // Only Lead Admin (creator) can archive the channel!
            $isLeadAdmin = (isset($conversation->created_by) && (int)$conversation->created_by === (int)$user->id);
            if (!$isLeadAdmin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Permission denied. Only the Lead Admin can archive or unarchive this channel.'
                ], 403);
            }

            $currentArchived = (bool)($conversation->is_archived ?? false);
            $conversation->is_archived = !$currentArchived;
            $conversation->save();

            $statusText = $conversation->is_archived ? 'archived' : 'unarchived';

            RecordSystemEventAction::execute([
                'conversation_id' => $conversation->id,
                'event_type'      => $conversation->is_archived ? 'channel_archived' : 'channel_unarchived',
                'actor_id'        => $user->id,
            ]);

            return response()->json([
                'success'     => true,
                'message'     => "Channel #{$conversation->name} has been {$statusText}.",
                'is_archived' => (bool)$conversation->is_archived,
                'data'        => [
                    'id'          => (int)$conversation->id,
                    'is_archived' => (bool)$conversation->is_archived,
                    'isArchived'  => (bool)$conversation->is_archived,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function dropConversation(Request $request, $id)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            $conversation = Conversation::find($id);
            if (!$conversation) {
                return response()->json(['success' => false, 'message' => 'Conversation not found'], 404);
            }

            // Members, roles and dropping are channel features: a direct message belongs to its two people,
            // and one of them must not be able to add a third person to it or delete it for both.
            if ($conversation->type !== 'channel') {
                return response()->json(['success' => false, 'message' => 'This is only available for channels.'], 403);
            }

            // Default channels cannot be dropped
            $isDefaultChannel = (bool)($conversation->is_system ?? false) || 
                (int)$conversation->id === 1 || 
                strtolower(trim($conversation->name)) === 'general';

            if ($isDefaultChannel) {
                return response()->json([
                    'success' => false,
                    'message' => 'Default company channels cannot be dropped.'
                ], 400);
            }

            // Lead Admin (creator) or channel admin can drop the channel
            $isLeadAdmin = (isset($conversation->created_by) && (int)$conversation->created_by === (int)$user->id);
            if (!$isLeadAdmin) {
                $userPivot = DB::table('conversation_members')
                    ->where('conversation_id', $conversation->id)
                    ->where('account_id', $user->id)
                    ->first();
                if ($userPivot && !empty($userPivot->is_admin)) {
                    $isLeadAdmin = true;
                }
            }

            if (!$isLeadAdmin && (int)$user->role_access !== 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Permission denied. Only a channel admin can drop this channel.'
                ], 403);
            }

            $channelName = $conversation->name;
            $convId = (int)$conversation->id;

            // Delete all associated messages, reactions, attachments, memberships, and conversation record from DB
            DB::transaction(function () use ($convId, $conversation) {
                $messageIds = DB::table('messages')
                    ->where('conversation_id', $convId)
                    ->pluck('id')
                    ->all();

                if (!empty($messageIds)) {
                    // 1. Delete message reactions
                    if (Schema::hasTable('message_reactions')) {
                        DB::table('message_reactions')->whereIn('message_id', $messageIds)->delete();
                    }

                    // 2. Delete message attachments
                    if (Schema::hasTable('message_attachments')) {
                        DB::table('message_attachments')->whereIn('message_id', $messageIds)->delete();
                    }

                    // 3. Delete messages
                    DB::table('messages')->where('conversation_id', $convId)->delete();
                }

                // 4. Delete conversation members
                DB::table('conversation_members')->where('conversation_id', $convId)->delete();

                // 5. Delete conversation record from DB
                $conversation->delete();
            });

            return response()->json([
                'success'   => true,
                'message'   => "Channel #{$channelName} and its messages have been dropped and removed from the database.",
                'droppedId' => (int)$id,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function markAllAsRead(Request $request)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            // Conversations the caller already belongs to, plus system channels for an active account.
            // Public channels the caller merely can see are not touched: marking them read would add
            // a membership row and bypass the channel's join rule.
            $memberConversationIds = DB::table('conversation_members')
                ->where('account_id', $user->id)
                ->pluck('conversation_id');

            $conversations = Conversation::visibleTo($user)
                ->where(function ($q) use ($memberConversationIds, $user) {
                    $q->whereIn('conversations.id', $memberConversationIds);
                    if ((int) $user->status === 1) {
                        $q->orWhere('conversations.is_system', true);
                    }
                })
                ->get();

            foreach ($conversations as $conv) {
                $maxId = (int) DB::table('messages')->where('conversation_id', $conv->id)->max('id');
                if ($maxId > 0) {
                    UpsertConversationMemberAction::readPosition((int) $conv->id, (int) $user->id, $maxId);
                    Cache::put("last_read_{$conv->id}_{$user->id}", $maxId);
                }
            }

            // Broadcast UnreadCountUpdated with 0 to current user so all badges clear immediately
            try {
                broadcast(new \App\Events\Messages\UnreadCountUpdated(
                    userId: $user->id,
                    conversationId: 0,
                    unreadCount: 0,
                    lastMessage: '',
                    lastMessageTime: '',
                    lastMessageSent: true
                ));
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('[MessagesController::markAllAsRead] Broadcast failed: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'All conversations marked as read'
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function getChannelSections(Request $request)
    {
        try {
            $sections = \App\Queries\Messages\GetChannelSectionsQuery::execute();
            return response()->json([
                'success' => true,
                'data' => $sections,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function saveChannelSection(Request $request)
    {
        try {
            $section = \App\Handlers\Messages\SaveChannelSectionHandler::execute($request->all());
            return response()->json([
                'success' => true,
                'data'    => $section,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function deleteChannelSection(Request $request, $id = null)
    {
        try {
            $data = [
                'id'   => $id ?? $request->input('id'),
                'name' => $request->input('name'),
            ];
            \App\Handlers\Messages\DeleteChannelSectionHandler::execute($data);
            return response()->json([
                'success' => true,
                'message' => 'Section deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function moveChannelToSection(Request $request)
    {
        try {
            \App\Handlers\Messages\MoveChannelToSectionHandler::execute($request->all());
            return response()->json([
                'success' => true,
                'message' => 'Channel moved successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}

