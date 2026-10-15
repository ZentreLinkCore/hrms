<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Notification;
use App\Models\AccountDetailVW;
use App\Queries\Messages\GetConversationMembersQuery;
use App\Queries\Messages\GetConversationsQuery;
use App\Queries\Messages\GetEmployeeProfileQuery;
use App\Queries\Messages\GetMessagesQuery;
use App\Queries\Messages\GetThreadRepliesQuery;
use App\Queries\Messages\GetUnreadCountQuery;
use App\Queries\Messages\GetPinnedMessagesQuery;
use App\Queries\Messages\SearchMentionsQuery;
use App\Queries\Messages\SearchMessagesQuery;
use App\Handlers\Messages\AddConversationMembersHandler;
use App\Handlers\Messages\ApproveJoinRequestHandler;
use App\Handlers\Messages\DeclineJoinRequestHandler;
use App\Handlers\Messages\CreateConversationHandler;
use App\Handlers\Messages\DeleteMessageHandler;
use App\Handlers\Messages\DropConversationHandler;
use App\Handlers\Messages\JoinChannelHandler;
use App\Handlers\Messages\RemoveConversationMemberHandler;
use App\Handlers\Messages\SendMessageHandler;
use App\Handlers\Messages\ToggleReactionHandler;
use App\Handlers\Messages\TogglePinMessageHandler;
use App\Handlers\Messages\UpdateMemberRoleHandler;
use App\Handlers\Messages\UpdateTicketStatusHandler;
use App\Actions\Messages\AdvanceThreadReadAction;
use App\Actions\Messages\GeneralAccessAction;
use App\Actions\Messages\IsChannelAdminAction;
use App\Actions\Messages\RecordSystemEventAction;
use App\Actions\Messages\UpsertConversationMemberAction;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\ValidationException;

class MessagesController extends Controller
{
    /**
     * The JSON error for a failed request.
     *
     * Only an exception a handler threw on purpose is shown to the user: its class is exactly `\Exception`
     * (`throw new \Exception($message, <http status>)`), its message is kept, and its code is the status when
     * that is a 4xx/5xx integer, otherwise $default (the status the catch answered with before). A validation
     * error is a 422 with its field errors and a prepared HttpResponseException keeps its own status and message.
     * A missing model is a 404 and a cache lock that timed out a 503, both without detail.
     *
     * Everything else is a bug or an outage (a database error, a TypeError, a Redis RuntimeException, a PHP
     * warning turned into an ErrorException): its text carries SQL, table, host and file names and its code
     * may be a string (an SQLSTATE such as '42S22'), so it is logged and answered with a fixed message.
     */
    private function errorResponse(\Throwable $e, int $default = 500): \Illuminate\Http\JsonResponse
    {
        if ($e instanceof ValidationException) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'errors'  => $e->errors(),
            ], 422);
        }

        if ($e instanceof HttpResponseException) {
            $payload = json_decode($e->getResponse()->getContent(), true);

            return response()->json([
                'success' => false,
                'message' => is_array($payload) && isset($payload['message']) ? $payload['message'] : 'The request could not be processed.',
            ], $e->getResponse()->getStatusCode());
        }

        if ($e instanceof ModelNotFoundException) {
            return response()->json(['success' => false, 'message' => 'Not found'], 404);
        }

        if ($e instanceof LockTimeoutException) {
            return response()->json(['success' => false, 'message' => 'Please try again.'], 503);
        }

        if (get_class($e) !== \Exception::class) {
            Log::error('[MessagesController] ' . $e->getMessage(), ['exception' => $e]);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }

        $code = $e->getCode();

        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
        ], is_int($code) && $code >= 400 && $code <= 599 ? $code : $default);
    }

    /**
     * Whether $avatar is a channel photo the app can load: an http(s) URL (what an upload answers with), a
     * `data:image/` URI, or the `storage/messages/<uuid>.<ext>` path an upload is stored under. A path from
     * somebody's device (`file://`, `content://`) or any other scheme is refused: every member would get a
     * broken picture.
     */
    private static function isStorableChannelAvatar(string $avatar): bool
    {
        if (preg_match('~^https?://[^\s/]+~i', $avatar) === 1 && filter_var($avatar, FILTER_VALIDATE_URL) !== false) {
            return true;
        }

        if (str_starts_with($avatar, 'data:image/')) {
            return true;
        }

        return preg_match('~^storage/messages/[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}\.[A-Za-z0-9]{1,10}$~', $avatar) === 1;
    }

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
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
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
                    $hasPendingRequest = DB::table('channel_join_requests')
                        ->where('conversation_id', $convModel->id)
                        ->where('account_id', $user->id)
                        ->where('status', 'pending')
                        ->exists();
                } catch (\Throwable $e) {
                    Log::warning('[MessagesController::getConversation] Could not check for a pending join request: ' . $e->getMessage(), [
                        'conversation_id' => $convModel->id,
                        'account_id'      => $user->id,
                    ]);
                }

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
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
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
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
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

            // The page and the typing state are for someone who may read the conversation. The same 404 as the
            // sibling endpoints, so the answer does not confirm that a private conversation exists either.
            if (!Conversation::isVisibleTo($id, $user)) {
                return response()->json(['success' => false, 'message' => 'Conversation not found'], 404);
            }

            $sinceId  = $request->input('since_id');
            $beforeId = $request->input('before_id');
            $aroundId = $request->input('around_id') ?? $request->input('around');
            // A page of messages, never more than 100 whatever the client asks for.
            $rawLimit = $request->input('limit');
            $limit    = is_numeric($rawLimit) ? max(1, min(100, (int) $rawLimit)) : 25;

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

            // The conversation was found and checked above, so its members are read without loading it again.
            $allMemberIds = Cache::remember("conv_all_members_{$id}", 300, function () use ($id) {
                return DB::table('conversation_members')
                    ->where('conversation_id', $id)
                    ->pluck('account_id')
                    ->toArray();
            });

            // One cache round trip for every other member's typing key, not one per member.
            $typingKeys = [];
            foreach ($allMemberIds as $memberId) {
                if ((int)$memberId === (int)$user->id) {
                    continue; // Skip the currently logged-in user
                }
                $typingKeys[] = "typing_{$id}_{$memberId}";
            }

            if (!empty($typingKeys)) {
                foreach (Cache::many($typingKeys) as $typist) {
                    if ($typist !== null) {
                        $isOtherUserTyping = true;
                        $typingUser        = $typist;
                        break;
                    }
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
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
        }
    }

    public function getUnreadCount(Request $request)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            return response()->json(GetUnreadCountQuery::execute());
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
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
                        $threadQuery->whereNull('reply_to_id')
                            ->orWhere('is_thread_broadcast', true);
                    })
                    ->visible()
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

                // Also mark any unread notification items for this conversation as read
                if (\Illuminate\Support\Facades\Schema::hasTable('notifications')) {
                    $affected = \App\Models\Notification::where('idacct', $user->id)
                        ->where('category', 'messages')
                        ->where('resource_type', 'conversation')
                        ->where('resource_id', (int) $id)
                        ->unread()
                        ->update(['read_at' => now()]);

                    if ($affected > 0) {
                        $totalUnreadNotifs = \App\Models\Notification::where('idacct', $user->id)
                            ->active()
                            ->unread()
                            ->count();

                        try {
                            broadcast(new \App\Events\Notifications\NotificationCountUpdated((int) $user->id, $totalUnreadNotifs));
                        } catch (\Throwable $e) {}
                    }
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
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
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
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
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
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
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
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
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
            return $this->errorResponse($e);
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
                    'has_more'           => (bool) ($result['has_more'] ?? false),
                    'read_receipts'      => $result['read_receipts'] ?? [],
                ]
            ]);
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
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

            // Clear unread replies count and mark notification as read for this thread and user
            if (\Illuminate\Support\Facades\Schema::hasTable('notifications')) {
                $threadNotifications = Notification::where('idacct', (int) $user->id)
                    ->where('status', 1)
                    ->where(function ($q) use ($user, $rootId) {
                        $q->where('dedup_key', "thread_{$user->id}_{$rootId}_message.reply")
                          ->orWhere('dedup_key', "msg_thread_{$rootId}_{$user->id}")
                          ->orWhere('data->thread_root_id', $rootId);
                    })
                    ->get();

                $notifUpdated = false;
                foreach ($threadNotifications as $threadNotif) {
                    $notifData = is_array($threadNotif->data) ? $threadNotif->data : [];
                    $needsSave = false;
                    if (is_null($threadNotif->read_at)) {
                        $threadNotif->read_at = now();
                        $needsSave = true;
                    }
                    if (!empty($notifData['unread_replies_count'])) {
                        $notifData['unread_replies_count'] = 0;
                        $threadNotif->data = $notifData;
                        $needsSave = true;
                    }
                    if ($needsSave) {
                        $threadNotif->save();
                        $notifUpdated = true;
                    }
                }

                if ($notifUpdated) {
                    $unreadNotifCount = Notification::where('idacct', (int) $user->id)
                        ->active()
                        ->unread()
                        ->count();
                    try {
                        broadcast(new \App\Events\Notifications\NotificationCountUpdated((int) $user->id, $unreadNotifCount));
                    } catch (\Throwable $e) {}
                }
            }

            return response()->json([
                'success'      => true,
                'message'      => 'Thread read position updated',
                'last_read_id' => $effectiveReadId,
            ]);
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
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
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
        }
    }

    public function getRecipients(Request $request)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            $search = trim((string) ($request->input('search') ?: $request->input('q') ?: ''));
            $type = (string) ($request->input('type') ?: 'all'); // 'all', 'channels', 'colleagues'
            $hasLimit = $request->has('limit');
            $limit = $hasLimit ? max(1, min(100, $request->integer('limit'))) : null;
            $page = max(1, $request->integer('page', 1));
            $offset = $request->has('offset') ? max(0, $request->integer('offset')) : (($page - 1) * ($limit ?? 25));

            // 1. Fetch public channels and announcements
            $channels = collect();
            if ($type === 'all' || $type === 'channels') {
                $channelsQuery = Conversation::visibleTo($user)->whereIn('type', ['channel', 'announcement']);
                if ($search !== '') {
                    $channelsQuery->where('name', 'like', "%{$search}%");
                }
                $channels = $channelsQuery->get()->map(function ($conv) {
                    return [
                        'id' => $conv->id,
                        'name' => $conv->name,
                        'department' => 'Company Channel',
                        'isChannel' => true,
                        'isAnnouncement' => $conv->type === 'announcement',
                        'role' => $conv->role
                    ];
                });
            }

            // 2. Fetch colleagues
            $colleaguesQuery = AccountDetailVW::where('status', '!=', 0);
            if (!$request->boolean('include_self')) {
                $colleaguesQuery->where('id', '!=', $user->id);
            }

            if ($search !== '') {
                $colleaguesQuery->where(function ($q) use ($search) {
                    $q->where('fullname', 'like', "%{$search}%")
                      ->orWhere('fname', 'like', "%{$search}%")
                      ->orWhere('lname', 'like', "%{$search}%")
                      ->orWhere('unit', 'like', "%{$search}%")
                      ->orWhere('position', 'like', "%{$search}%");
                });
            }

            // If only channels requested
            if ($type === 'channels') {
                $total = $channels->count();
                $data = $hasLimit ? $channels->slice($offset, $limit)->values() : $channels;
                return response()->json([
                    'success' => true,
                    'data' => $data->all(),
                    'has_more' => $hasLimit ? ($offset + $limit) < $total : false,
                    'total' => $total,
                    'page' => $page,
                ]);
            }

            // If unpaginated (legacy callers)
            if (!$hasLimit) {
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
                        ];
                    });

                $merged = $channels->merge($colleagues)->values();
                return response()->json([
                    'success' => true,
                    'data' => $merged->all(),
                    'has_more' => false,
                    'total' => $merged->count(),
                ]);
            }

            // Paginated with limit (batched on backend)
            $channelCount = $channels->count();
            $colleagueCount = $colleaguesQuery->count();
            $total = $channelCount + $colleagueCount;

            $pageItems = collect();

            if ($offset < $channelCount) {
                // Slicing channels
                $takeChannels = min($limit, $channelCount - $offset);
                $pageItems = $channels->slice($offset, $takeChannels)->values();

                $remainingLimit = $limit - $takeChannels;
                if ($remainingLimit > 0 && $colleagueCount > 0) {
                    $colleaguesBatch = $colleaguesQuery
                        ->skip(0)
                        ->take($remainingLimit)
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
                            ];
                        });
                    $pageItems = $pageItems->merge($colleaguesBatch);
                }
            } else {
                // Offset is beyond channels: load directly from colleagues with SQL LIMIT & OFFSET
                $colleagueOffset = $offset - $channelCount;
                $colleaguesBatch = $colleaguesQuery
                    ->skip($colleagueOffset)
                    ->take($limit)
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
                        ];
                    });
                $pageItems = $colleaguesBatch;
            }

            $hasMore = ($offset + $limit) < $total;

            return response()->json([
                'success' => true,
                'data' => $pageItems->values()->all(),
                'has_more' => $hasMore,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
            ]);
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
        }
    }

    public function createConversation(Request $request)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            // Column sizes: conversations.name and .description are VARCHAR(255), .avatar is TEXT.
            $request->validate([
                'type'            => ['nullable', 'string', 'in:dm,direct,channel'],
                'name'            => ['nullable', 'string', 'max:255'],
                'description'     => ['nullable', 'string', 'max:255'],
                'avatar'          => ['nullable', 'string', 'max:65535'],
                'recipient_id'    => ['nullable', 'integer', 'min:1'],
                'recipient_ids'   => ['nullable', 'array', 'max:1000'],
                'recipient_ids.*' => ['integer', 'min:1'],
                'admin_ids'       => ['nullable', 'array', 'max:1000'],
                'admin_ids.*'     => ['integer', 'min:1'],
            ]);

            $data = CreateConversationHandler::execute(
                $request->only(['type', 'name', 'description', 'recipient_id', 'recipient_ids', 'admin_ids', 'privacy'])
                + ['is_private' => $request->boolean('is_private')]
            );

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
        }
    }

    public function joinChannel(Request $request, $id)
    {
        try {
            $result = JoinChannelHandler::execute(['conversation_id' => $id]);

            $conversations = GetConversationsQuery::execute();
            $updatedConv = collect($conversations)->first(fn($c) => (int)($c['id'] ?? 0) === (int)$id);

            if ($result['requires_approval']) {
                return response()->json([
                    'success'                  => true,
                    'requires_approval'        => true,
                    'has_pending_join_request' => true,
                    'message'                  => 'Join request sent. Awaiting channel admin approval.',
                    'data'                     => $updatedConv,
                    'conversation'             => $updatedConv,
                ]);
            }

            return response()->json([
                'success'      => true,
                'message'      => 'You have joined #' . $result['channel_name'],
                'data'         => $updatedConv,
                'conversation' => $updatedConv,
            ]);
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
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

            if (!IsChannelAdminAction::execute(['conversation' => $conversation, 'account_id' => (int) $user->id])) {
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
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
        }
    }

    public function approveJoinRequest(Request $request, $id, $requestId)
    {
        try {
            ApproveJoinRequestHandler::execute(['conversation_id' => $id, 'request_id' => $requestId]);

            return response()->json([
                'success' => true,
                'message' => 'Join request approved.',
            ]);
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
        }
    }

    public function declineJoinRequest(Request $request, $id, $requestId)
    {
        try {
            DeclineJoinRequestHandler::execute(['conversation_id' => $id, 'request_id' => $requestId]);

            return response()->json([
                'success' => true,
                'message' => 'Join request declined.',
            ]);
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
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

            // Name, description, privacy and the photo are channel features: a direct message belongs to its two
            // people, and an administrator must not be able to rename (or write a system event into) someone else's.
            if ($conversation->type !== 'channel') {
                return response()->json(['success' => false, 'message' => 'This is only available for channels.'], 403);
            }

            // Check if this is a default system channel: the is_system flag (the migration back-fill flags the
            // legacy default channels), never an id or a name.
            $isSystemChannel = (bool)$conversation->is_system;

            $isAdminRole = in_array((int)($user->role_access ?? 0), [1, 2]);
            $isCreator = isset($conversation->created_by) && (int)$conversation->created_by === (int)$user->id;

            $isMember = false;
            $isCoAdmin = false;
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

            // Column sizes: conversations.name and .description are VARCHAR(255), .avatar is TEXT.
            $request->validate([
                'name'              => ['nullable', 'string', 'max:255'],
                'description'       => ['nullable', 'string', 'max:255'],
                'avatar'            => ['bail', 'nullable', 'string', 'max:65535', function ($attribute, $value, $fail) {
                    if (is_string($value) && !self::isStorableChannelAvatar($value)) {
                        $fail('The avatar must be an uploaded image URL.');
                    }
                }],
                'privacy'           => ['nullable', 'string', 'max:20'],
                'is_private'        => ['nullable', 'boolean'],
                'requires_approval' => ['nullable', 'boolean'],
                'requiresApproval'  => ['nullable', 'boolean'],
            ]);

            // A channel is not given the name of a default company channel (the app tells them apart by name).
            if ($request->filled('name') && !$isSystemChannel && trim($request->input('name')) !== $conversation->name) {
                CreateConversationHandler::assertNameIsNotReserved(trim($request->input('name')));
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
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
        }
    }

    public function getEmployeeProfile(Request $request, $id)
    {
        try {
            $profile = GetEmployeeProfileQuery::execute(['id' => $id]);
            if ($profile === null) {
                return response()->json(['success' => false, 'message' => 'Employee profile not found'], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $profile,
            ]);
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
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
            $response = $this->errorResponse($e);
            // A refused or bad request is not a server failure worth an error log
            if ($response->getStatusCode() === 500) {
                Log::error('[MessagesController::toggleReaction] Failed to toggle reaction: ' . $e->getMessage(), [
                    'conversation_id' => $conversationId,
                    'message_id'      => $messageId,
                    'emoji'           => $request->input('emoji'),
                    'exception'       => $e,
                ]);
            }

            return $response;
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
            return $this->errorResponse($e);
        }
    }

    public function getPinnedMessages(Request $request, $conversationId)
    {
        try {
            if ($denied = $this->checkSystemChannelAccess($conversationId)) return $denied;

            $result = GetPinnedMessagesQuery::page([
                'conversation_id' => $conversationId,
            ]);

            return response()->json([
                'success'  => true,
                'data'     => $result['messages'],
                'has_more' => $result['has_more'],
            ]);
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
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
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
        }
    }

    public function deleteMessage(Request $request, $conversationId, $messageId)
    {
        try {
            // AC-34 (write guard): inactive users cannot delete messages in General.
            if ($denied = $this->checkSystemChannelAccess($conversationId)) return $denied;

            $data = DeleteMessageHandler::execute([
                'conversation_id' => $conversationId,
                'message_id'      => $messageId,
            ]);

            return response()->json([
                'success' => true,
                'data'    => $data,
            ]);
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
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
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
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
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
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

            $result = UpdateTicketStatusHandler::execute(
                $request->only(['status', 'status_color', 'reason'])
                + ['conversation_id' => $conversationId, 'message_id' => $messageId]
            );

            return response()->json([
                'success' => true,
                'data'    => $result['data'],
                'message' => $result['message'],
            ]);
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
        }
    }

    public function getConversationMembers(Request $request, $id)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
            }

            return response()->json(GetConversationMembersQuery::execute([
                'conversation_id' => $id,
                'page'            => $request->input('page', 1),
                'limit'           => $request->input('limit', (int)$request->input('per_page', 30)),
                'search'          => $request->input('search', ''),
            ]));
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
        }
    }

    public function removeConversationMember(Request $request, $id, $memberId)
    {
        try {
            $result = RemoveConversationMemberHandler::execute(['conversation_id' => $id, 'member_id' => $memberId]);

            return response()->json([
                'success'         => true,
                'message'         => $result['is_self'] ? 'You have left the group.' : 'Member removed successfully.',
                'removedMemberId' => $result['removed_member_id'],
            ]);
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
        }
    }

    public function addConversationMembers(Request $request, $id)
    {
        try {
            AddConversationMembersHandler::execute([
                'conversation_id' => $id,
                'member_ids'      => $request->input('member_ids', []),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Members added successfully.'
            ]);
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
        }
    }

    public function updateMemberRole(Request $request, $id, $memberId)
    {
        try {
            $isAdmin = $request->boolean('is_admin') || in_array(strtolower($request->input('role', '')), ['admin', 'co-admin']);

            $result = UpdateMemberRoleHandler::execute([
                'conversation_id' => $id,
                'member_id'       => $memberId,
                'is_admin'        => $isAdmin,
            ]);

            return response()->json([
                'success' => true,
                'message' => $isAdmin ? 'Member promoted to Co-Admin.' : 'Member role reverted to Member.',
                'data' => [
                    'conversationId' => $result['conversation_id'],
                    'memberId'       => $result['member_id'],
                    'isAdmin'        => $result['is_admin'],
                    'role'           => $isAdmin ? 'Co-Admin' : 'Member',
                ]
            ]);
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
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

            // Default channels cannot be archived: a system channel, or one with no creator (Company Announcements
            // is not flagged is_system, and has no creator)
            if (empty($conversation->created_by) || (bool)$conversation->is_system) {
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
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
        }
    }

    public function dropConversation(Request $request, $id)
    {
        try {
            $result = DropConversationHandler::execute(['conversation_id' => $id]);

            return response()->json([
                'success'   => true,
                'message'   => "Channel #{$result['channel_name']} and its messages have been dropped and removed from the database.",
                'droppedId' => $result['dropped_id'],
            ]);
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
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

            $conversationIds = Conversation::visibleTo($user)
                ->where(function ($q) use ($memberConversationIds, $user) {
                    $q->whereIn('conversations.id', $memberConversationIds);
                    if ((int) $user->status === 1) {
                        $q->orWhere('conversations.is_system', true);
                    }
                })
                ->pluck('conversations.id');

            // The newest message of every conversation in one query, then every read position in one
            // statement. A position only moves forward, so what is stored can be ahead of the newest id.
            $newestIds = DB::table('messages')
                ->whereIn('conversation_id', $conversationIds)
                ->groupBy('conversation_id')
                ->selectRaw('conversation_id, MAX(id) as max_id')
                ->pluck('max_id', 'conversation_id')
                ->all();

            $storedPositions = UpsertConversationMemberAction::advanceReadPositions((int) $user->id, $newestIds);

            foreach ($storedPositions as $conversationId => $lastReadId) {
                Cache::put("last_read_{$conversationId}_{$user->id}", $lastReadId);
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
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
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
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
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
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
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
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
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
        } catch (\Throwable $e) {
            return $this->errorResponse($e);
        }
    }
}

