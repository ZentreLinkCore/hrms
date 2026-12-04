<?php

namespace App\Handlers\Messages;

use App\Handlers\Approval\ProcessApprovalDecisionHandler;
use App\Handlers\Handler;
use App\Events\Messages\MessageSent;
use App\Events\Messages\UnreadCountUpdated;
use App\Models\Account;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\MessageAttachment;
use App\Queries\Messages\GetMessagesQuery;
use App\Actions\Messages\AdvanceThreadReadAction;
use App\Actions\Messages\CalculateMemberUnreadCountsAction;
use App\Actions\Messages\ResolveMentionsAction;
use App\Actions\Messages\UpsertConversationMemberAction;
use App\Actions\Notifications\CreateNotificationAction;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SendMessageHandler extends Handler
{
    /**
     * A send carrying the same client_id is a replay for this long after the first one. It has to outlast
     * the client's request timeout (30 s) plus a manual retry tap: a retry after a lost response must get
     * the original message back, not a duplicate.
     */
    private const REPLAY_WINDOW_SECONDS = 600;

    /** Most files one message may carry. */
    private const MAX_ATTACHMENTS = 10;

    /** The kinds of attachment the app sends (the upload endpoint answers image, video, audio, pdf, excel or file). */
    private const ATTACHMENT_TYPES = ['image', 'video', 'audio', 'voice', 'gif', 'pdf', 'excel', 'file'];

    public const MAX_TEXT_LENGTH = 4000;

    /** The only stored-file path UploadAttachmentHandler issues: storage/messages/<uuid>.<ext>. */
    private const UPLOAD_PATH_PATTERN = '#^storage/messages/[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}\.[a-z0-9]{1,8}$#';

    /**
     * Send a message. When the request carries a client_id, the same sender repeating it in the
     * same conversation within the replay window (a retry after a lost response, a double tap)
     * gets the message that was already created: no second row, no second broadcast.
     */
    public static function execute($params = [])
    {
        $user = auth()->user();
        $conversationId = $params['conversation_id'] ?? null;
        $clientId = self::normalizeClientId($params['client_id'] ?? null);

        if (!$user || !$conversationId || $clientId === null) {
            return self::send($params);
        }

        $replayKey = "send_replay_{$conversationId}_{$user->id}_" . md5($clientId);

        // The lock makes check-then-create atomic, so two copies of one send cannot both create.
        return Cache::lock("lock_{$replayKey}", 5)->block(3, function () use ($params, $user, $conversationId, $replayKey) {
            $firstId = Cache::get($replayKey);
            if ($firstId) {
                $first = Message::with(['sender', 'reactions', 'attachments', 'parent.sender'])
                    ->where('conversation_id', $conversationId)
                    ->find($firstId);
                if ($first) {
                    return GetMessagesQuery::formatMessage($first, $user, 0);
                }
            }

            $sent = self::send($params);
            if (is_array($sent) && isset($sent['id'])) {
                Cache::put($replayKey, $sent['id'], self::REPLAY_WINDOW_SECONDS);
            }

            return $sent;
        });
    }

    /** The client's own id for this send: a short string, or null when absent or unusable. */
    private static function normalizeClientId($value): ?string
    {
        if (!is_string($value) && !is_int($value)) {
            return null;
        }

        $value = trim((string) $value);

        return $value === '' ? null : mb_substr($value, 0, 64);
    }

    private static function send($params = [])
    {
        $user = auth()->user();
        if (!$user) {
            throw new \Exception('Unauthenticated', 401);
        }

        $conversationId = $params['conversation_id'] ?? null;
        $text = $params['text'] ?? '';
        $replyTo = $params['reply_to'] ?? null;
        $attachments = $params['attachments'] ?? [];
        $linkedTicketParam = $params['linked_ticket'] ?? $params['linkedTicket'] ?? null;
        // "Also send to #channel": a thread reply the author also wants in the room.
        $isThreadBroadcast = (bool) ($params['is_thread_broadcast'] ?? false);
        if (is_string($linkedTicketParam)) {
            $decoded = json_decode($linkedTicketParam, true);
            if (is_array($decoded)) {
                $linkedTicketParam = $decoded;
            }
        }

        if (!$conversationId) {
            throw new \Exception('Conversation ID is required', 400);
        }

        // Post only where you can read: a private channel or someone else's DM
        // must not accept messages from a guessed id. 404, not 403, so the
        // response does not confirm the conversation exists.
        if (!Conversation::isVisibleTo($conversationId, $user)) {
            throw new \Exception('Conversation not found', 404);
        }

        $targetConversation = Conversation::find($conversationId);
        if ($targetConversation && $targetConversation->type === 'announcement') {
            $isAdmin = in_array((int)$user->role_access, [1, 2, 4, 7]);
            $isCreator = $targetConversation->created_by && (int)$targetConversation->created_by === (int)$user->id;
            if (!$isAdmin && !$isCreator) {
                throw new \Exception('Permission denied. Company Announcements is a broadcast-only channel.', 403);
            }
        }

        if ($targetConversation && $targetConversation->type === 'channel' && empty($targetConversation->is_system)) {
            $isMember = DB::table('conversation_members')
                ->where('conversation_id', $conversationId)
                ->where('account_id', $user->id)
                ->exists();
            if (!$isMember) {
                throw new \Exception('You must join this channel before sending messages.', 403);
            }
        }

        // A message needs something to say - text, an attachment or a linked ticket - and a bounded length.
        if (trim((string) $text) === '' && empty($attachments) && empty($linkedTicketParam)) {
            throw new \Exception('A message needs text or an attachment.', 422);
        }
        if (mb_strlen((string) $text) > self::MAX_TEXT_LENGTH) {
            throw new \Exception('A message cannot exceed ' . self::MAX_TEXT_LENGTH . ' characters.', 422);
        }
        self::assertValidAttachments($attachments);

        return DB::transaction(function () use ($user, $conversationId, $text, $replyTo, $attachments, $linkedTicketParam, $isThreadBroadcast, $params) {
            // Resolve reply_to_id (could be passed directly, or nested inside replyTo object)
            $replyToId = null;
            if ($replyTo) {
                if (is_numeric($replyTo)) {
                    $replyToId = (int)$replyTo;
                } elseif (is_array($replyTo) && isset($replyTo['id'])) {
                    $replyToId = (int)$replyTo['id'];
                } elseif (is_object($replyTo) && isset($replyTo->id)) {
                    $replyToId = (int)$replyTo->id;
                }
            }

            // A reply's parent must be a message of this conversation: its text, sender and avatar are
            // returned and broadcast with the reply, so a parent elsewhere would disclose that message.
            if ($replyToId && !Message::where('conversation_id', $conversationId)->whereKey($replyToId)->exists()) {
                throw new \Exception('The message you are replying to was not found.', 422);
            }

            // A card exists only when the client attaches one of the sender's own applications; it is
            // verified and described from the application itself, never from what the request claims.
            $linkedTicket = (!empty($linkedTicketParam) && is_array($linkedTicketParam))
                ? self::ownedLinkedTicket($linkedTicketParam, $user)
                : [];

            $mentionsParam = $params['mentions'] ?? [];
            $resolvedMentions = ResolveMentionsAction::execute([
                'mentions'        => $mentionsParam,
                'text'            => $text,
                'conversation_id' => $conversationId,
            ]);

            $message = Message::create([
                'conversation_id' => $conversationId,
                'sender_id' => $user->id,
                'text' => $text,
                'reply_to_id' => $replyToId,
                // Meaningless without a parent, so never set it on a root message.
                'is_thread_broadcast' => $replyToId ? $isThreadBroadcast : false,
                'linked_ticket_id' => $linkedTicket['id'] ?? null,
                'linked_ticket_type' => $linkedTicket['type'] ?? null,
                'linked_ticket_title' => $linkedTicket['title'] ?? null,
                'linked_ticket_status' => $linkedTicket['status'] ?? null,
                'linked_ticket_status_color' => $linkedTicket['status_color'] ?? $linkedTicket['statusColor'] ?? null,
                'linked_ticket_data' => $linkedTicket,
                // [] = resolved, nothing to link; null is reserved for rows never resolved (legacy), which
                // the list query re-resolves on every load.
                'mentions' => $resolvedMentions ?: [],
            ]);

            // Clear typing state in Cache and broadcast typing stopped immediately
            Cache::forget("typing_{$conversationId}_{$user->id}");
            if ($replyToId) {
                Cache::forget("typing_{$conversationId}_{$replyToId}_{$user->id}");
            }
            $userName = trim($user->fname . ' ' . $user->lname);
            // Broadcast only once the transaction has committed (no network call while locks are held).
            DB::afterCommit(function () use ($conversationId, $user, $userName, $replyToId) {
                try {
                    broadcast(new \App\Events\Messages\UserTyping((int)$conversationId, (int)$user->id, $userName, $replyToId, false));
                } catch (\Throwable $e) {
                    Log::warning('[SendMessageHandler] UserTyping broadcast failed: ' . $e->getMessage());
                }
            });

            // Save attachments
            foreach ($attachments as $att) {
                MessageAttachment::create([
                    'message_id' => $message->id,
                    'name' => self::safeAttachmentName($att['name'] ?? null),
                    'size' => $att['size'] ?? '0 KB',
                    'type' => isset($att['type']) ? strtolower($att['type']) : 'file',
                    'path' => $att['path'] ?? 'uploads/attachments/' . Str::random(20),
                    'width' => self::mediaDimension($att['width'] ?? null),
                    'height' => self::mediaDimension($att['height'] ?? null),
                ]);
            }

            // Load relations to return full formatted object
            $message->load(['sender', 'reactions', 'attachments', 'parent.sender']);

            $timeStr = $message->created_at->format('h:i A');

            $threadRootId = null;
            if ($message->reply_to_id) {
                $curr = $message->parent;
                $visited = [$message->id];
                $rootCandidate = (int) $message->reply_to_id;
                while ($curr && $curr->reply_to_id !== null && !in_array($curr->id, $visited, true)) {
                    $visited[] = $curr->id;
                    $rootCandidate = (int) $curr->reply_to_id;
                    $curr = Message::where('conversation_id', $conversationId)->find($curr->reply_to_id);
                }
                $threadRootId = $rootCandidate;
            }

            $formattedMessage = [
                'id' => $message->id,
                'text' => $message->text,
                'isSent' => true, // for the sender's own UI
                'sender' => $user->fname . ' ' . $user->lname,
                'senderId' => $user->id,
                'senderAvatar' => GetMessagesQuery::resolveAvatarUrl($user->pic),
                'time' => $timeStr,
                'created_at' => $message->created_at ? $message->created_at->toIso8601String() : now()->toIso8601String(),
                'read' => false,
                'reply_to_id' => $message->reply_to_id ? (int) $message->reply_to_id : null,
                'replyTo' => $message->parent ? [
                    'id' => $message->parent->id,
                    'text' => GetMessagesQuery::stripCodeBlocks($message->parent->text),
                    'sender' => (int)$message->parent->sender_id === (int)$user->id
                        ? 'You'
                        : ($message->parent->sender
                            ? ($message->parent->sender->fname . ' ' . $message->parent->sender->lname)
                            : 'Colleague'),
                    'senderAvatar' => $message->parent->sender
                        ? GetMessagesQuery::resolveAvatarUrl($message->parent->sender->pic)
                        : null,
                ] : null,
                // Needed for the frontend to immediately display the correct "Also Send As" UI
                // without waiting for the next poll to reconcile from GetMessagesQuery.
                'isThreadBroadcast' => (bool) ($message->is_thread_broadcast ?? false),
                'threadRootId'      => $threadRootId,
                'replyToIsRoot'     => $message->parent ? is_null($message->parent->reply_to_id) : null,
                'reactions' => [],
                'attachments' => GetMessagesQuery::formatAttachments($message->attachments),
                'linkedTicket' => $message->linked_ticket_id ? array_merge(
                    is_array($linkedTicket) ? $linkedTicket : [],
                    [
                        'id' => $message->linked_ticket_id,
                        'type' => $message->linked_ticket_type,
                        'title' => $message->linked_ticket_title,
                        'status' => $message->linked_ticket_status,
                        'statusColor' => $message->linked_ticket_status_color,
                        'date' => $linkedTicket['date'] ?? null,
                    ]
                ) : null,
                'linked_ticket' => $message->linked_ticket_id ? array_merge(
                    is_array($linkedTicket) ? $linkedTicket : [],
                    [
                        'id' => $message->linked_ticket_id,
                        'type' => $message->linked_ticket_type,
                        'title' => $message->linked_ticket_title,
                        'status' => $message->linked_ticket_status,
                        'statusColor' => $message->linked_ticket_status_color,
                        'date' => $linkedTicket['date'] ?? null,
                    ]
                ) : null,
                'mentions'       => ResolveMentionsAction::formatForViewer($resolvedMentions, (int)$user->id),
                'isUserTargeted' => collect(ResolveMentionsAction::formatForViewer($resolvedMentions, (int)$user->id))->contains('is_targeted', true),
            ];

            // ── Writes that belong to the transaction ─────────────────────────────────
            $isThreadReply = !empty($message->reply_to_id);
            $conversation = Conversation::find($conversationId);
            if ($conversation) {
                $conversation->touch();
                // Also update the sender's last_read cache/DB (their other sessions and navbar are told below)
                UpsertConversationMemberAction::readPosition((int) $conversationId, (int) $user->id, (int) $message->id);
                Cache::put("last_read_{$conversationId}_{$user->id}", $message->id);
                // A thread reply also means the sender has seen that thread up to it
                // (threads keep their own read positions - see AdvanceThreadReadAction).
                if ($isThreadReply && $threadRootId) {
                    AdvanceThreadReadAction::execute([
                        'thread_root_id' => (int) $threadRootId,
                        'account_id'     => (int) $user->id,
                        'message_id'     => (int) $message->id,
                    ]);
                }
            }

            // ── Create notifications for mentions, DMs, and thread replies (FR-14, AC-38) ────────
            self::dispatchMessageNotifications($user, $conversation, $message, $resolvedMentions, $text, $attachments, $threadRootId);

            // ── Broadcasts: only once the transaction has committed ────────────────────
            // A broadcast inside the transaction reaches clients for a message that a later failure
            // (a lock timeout, a rollback) removes, and holds the connection open for one network call
            // per member. Each event is best effort: a failure is logged and never fails the send.
            DB::afterCommit(function () use ($conversationId, $user, $message, $formattedMessage, $resolvedMentions, $text, $attachments, $timeStr, $isThreadReply, $conversation) {
                try {
                    // One payload for every subscriber, so linked messages are shown only as far as any
                    // employee may read them; the sender's own response keeps the sender's view.
                    $broadcastMessage = $formattedMessage;
                    $broadcastMessage['mentions'] = ResolveMentionsAction::formatForViewer($resolvedMentions, 0);
                    broadcast(new MessageSent($conversationId, $broadcastMessage));
                } catch (\Throwable $e) {
                    Log::warning('[SendMessageHandler] MessageSent broadcast failed: ' . $e->getMessage());
                }

                if (!$conversation) {
                    return;
                }

                $previewText = 'Sent a message';
                if (!empty(trim($text))) {
                    $cleaned = GetMessagesQuery::stripCodeBlocks($text);
                    $previewText = mb_substr($cleaned ?: $text, 0, 80);
                } elseif (!empty($message->linked_ticket_title)) {
                    $previewText = 'Ticket: ' . $message->linked_ticket_title;
                } elseif (!empty($attachments)) {
                    $firstAtt = $attachments[0] ?? [];
                    $attType = strtolower($firstAtt['type'] ?? '');
                    if (str_contains($attType, 'image') || in_array($attType, ['image', 'photo', 'gif'])) {
                        $previewText = 'Sent a photo';
                    } elseif (str_contains($attType, 'video') || in_array($attType, ['video'])) {
                        $previewText = 'Sent a video';
                    } elseif (str_contains($attType, 'audio') || in_array($attType, ['audio', 'voice'])) {
                        $previewText = 'Sent a voice message';
                    } else {
                        $previewText = 'Sent a file';
                    }
                }

                try {
                    broadcast(new UnreadCountUpdated(
                        userId: $user->id,
                        conversationId: (int)$conversationId,
                        unreadCount: 0,
                        lastMessage: $previewText,
                        lastMessageTime: $timeStr,
                        lastMessageSent: true,
                        isThreadReply: $isThreadReply
                    ));
                } catch (\Throwable $e) {
                    Log::warning('[SendMessageHandler] Sender UnreadCountUpdated broadcast failed: ' . $e->getMessage());
                }

                // Every other member's unread count in ONE grouped query from their stored read position
                // (not one count per member): messages after it that they did not send.
                $unreadByMember = CalculateMemberUnreadCountsAction::execute([
                    'conversation_id'   => (int) $conversationId,
                    'except_account_id' => (int) $user->id,
                ]);

                // A manager-only channel is visible only to role_access 1, 2 and 7 (Conversation::scopeVisibleTo):
                // a membership row held by anyone else must not receive previews of its messages. One query
                // for the whole member list, not one per member.
                if ($conversation->role === 'manager' && $unreadByMember->isNotEmpty()) {
                    $mayRead = Account::whereIn('id', $unreadByMember->keys()->all())
                        ->whereIn('role_access', [1, 2, 7])
                        ->pluck('id')
                        ->map(fn ($id) => (int) $id)
                        ->all();
                    $unreadByMember = $unreadByMember->only($mayRead);
                }

                foreach ($unreadByMember as $memberId => $unreadForThisConv) {
                    try {
                        broadcast(new UnreadCountUpdated(
                            userId: (int) $memberId,
                            conversationId: $conversationId,
                            unreadCount: (int) $unreadForThisConv,
                            lastMessage: $previewText,
                            lastMessageTime: $timeStr,
                            lastMessageSent: false, // from recipient's perspective
                            isThreadReply: $isThreadReply
                        ));
                    } catch (\Throwable $e) {
                        Log::warning('[SendMessageHandler] Recipient UnreadCountUpdated broadcast failed: ' . $e->getMessage());
                    }
                }
            });

            return $formattedMessage;
        });
    }

    /**
     * An attachment path is stored and later used to delete a file, so it must be one the upload
     * endpoint issued and that still exists. Anything else, in particular a path that climbs out of
     * the storage folder, an absolute path or a URL, is refused.
     */
    private static function assertValidAttachments($attachments): void
    {
        if (!is_array($attachments) || count($attachments) > self::MAX_ATTACHMENTS) {
            throw new \Exception('Invalid attachment.', 422);
        }
        foreach ($attachments as $att) {
            if (!is_array($att)) {
                throw new \Exception('Invalid attachment.', 422);
            }
            // Optional fields: when present they must be what the app sends, and fit their columns.
            $type = $att['type'] ?? null;
            if ($type !== null && (!is_string($type) || !in_array(strtolower($type), self::ATTACHMENT_TYPES, true))) {
                throw new \Exception('Invalid attachment.', 422);
            }
            $size = $att['size'] ?? null;
            if ($size !== null && (!is_string($size) || mb_strlen($size) > 20)) {
                throw new \Exception('Invalid attachment.', 422);
            }
            $name = $att['name'] ?? null;
            if ($name !== null && (!is_string($name) || mb_strlen($name) > 255)) {
                throw new \Exception('Invalid attachment.', 422);
            }
            $path = $att['path'] ?? null;
            if ($path === null || $path === '') {
                continue;
            }
            if (!is_string($path)) {
                throw new \Exception('Invalid attachment.', 422);
            }
            if (!preg_match(self::UPLOAD_PATH_PATTERN, $path) || !Storage::disk('public')->exists(substr($path, strlen('storage/')))) {
                throw new \Exception('Invalid attachment.', 422);
            }
        }
    }

    /** A display name only: no directory part, no control characters, bounded length. */
    private static function safeAttachmentName($name): string
    {
        $name = is_string($name) ? $name : '';
        $name = preg_replace('#^.*[/\\\\]#', '', $name);
        $name = trim(preg_replace('/[\x00-\x1F\x7F]/u', '', (string) $name));

        return $name === '' ? 'attachment.dat' : mb_substr($name, 0, 255);
    }

    /**
     * A media width/height sent by the client: a positive pixel count, or null when absent
     * or not a sane integer (files carry none).
     */
    private static function mediaDimension($value): ?int
    {
        $pixels = filter_var($value, FILTER_VALIDATE_INT);

        return ($pixels !== false && $pixels > 0 && $pixels <= 20000) ? $pixels : null;
    }

    /**
     * The card for an application the sender attaches to a message. It must be the sender's own
     * application, found by its exact document number, otherwise 422: the card's details are read
     * from the application, so any other application would show its owner's remarks and dates.
     * Type, title, status and details come from the application, not from the request.
     */
    private static function ownedLinkedTicket(array $requested, $user): array
    {
        $docnumber = $requested['id'] ?? null;
        $application = ((is_string($docnumber) || is_int($docnumber)) && $docnumber !== '')
            ? ProcessApprovalDecisionHandler::findByDocnumber((string) $docnumber)
            : null;

        if (!$application || (int) $application->idacct !== (int) $user->id) {
            throw new \Exception('Invalid ticket.', 422);
        }

        [$status, $color] = match ((int) $application->status) {
            1 => ['Approved', 'success'],
            2 => ['Declined', 'error'],
            3 => ['Cancelled', 'default'],
            default => ['Pending', 'warning'],
        };
        $details = GetMessagesQuery::resolveApplicationDetails(
            $application->docnumber,
            GetMessagesQuery::typeHintFor($application)
        );
        $fallbackType = [
            'ot' => 'overtime', 'leave' => 'leave', 'obt' => 'obt', 'cs' => 'attendance', 'aa' => 'attendance',
        ][ProcessApprovalDecisionHandler::aliasFor($application)] ?? 'general';

        return array_merge(
            ['dateApplied' => !empty($application->created_at) ? Carbon::parse($application->created_at)->format('M j, Y') : null],
            $details,
            [
                'id'           => $application->docnumber,
                'type'         => $details['type'] ?? $fallbackType,
                'title'        => $details['title'] ?? 'Application Request',
                'status'       => $status,
                'statusColor'  => $color,
                'status_color' => $color,
            ]
        );
    }

    /**
     * Dispatch notifications for mentions, direct messages, and thread replies.
     * Adheres strictly to FR-14 / AC-38.
     */
    private static function dispatchMessageNotifications(
        Account $sender,
        ?Conversation $conversation,
        Message $message,
        array $resolvedMentions,
        ?string $text,
        array $attachments,
        ?int $threadRootId = null
    ): void {
        if (!$conversation) {
            return;
        }

        $senderName = trim(($sender->fname ?? '') . ' ' . ($sender->lname ?? '')) ?: ($sender->nickname ?: 'Colleague');
        $channelName = ltrim($conversation->name ?? '', '#');
        $isDirect = in_array($conversation->type, ['direct', 'dm'], true);

        // Preview snippet for notification body
        $previewText = 'Sent a message';
        if (!empty(trim((string) $text))) {
            $cleaned = GetMessagesQuery::stripCodeBlocks($text);
            $previewText = mb_substr($cleaned ?: $text, 0, 100);
        } elseif (!empty($message->linked_ticket_title)) {
            $previewText = 'Ticket: ' . $message->linked_ticket_title;
        } elseif (!empty($attachments)) {
            $firstAtt = $attachments[0] ?? [];
            $attType = strtolower($firstAtt['type'] ?? '');
            if (str_contains($attType, 'image') || in_array($attType, ['image', 'photo', 'gif'])) {
                $previewText = 'Sent a photo';
            } elseif (str_contains($attType, 'video') || in_array($attType, ['video'])) {
                $previewText = 'Sent a video';
            } elseif (str_contains($attType, 'audio') || in_array($attType, ['audio', 'voice'])) {
                $previewText = 'Sent a voice message';
            } else {
                $previewText = 'Sent a file';
            }
        }

        $senderAvatarUrl = GetMessagesQuery::resolveAvatarUrl($sender->pic);
        $isPrivate = (bool) (!empty($conversation->is_private) || $conversation->role === 'manager');

        $actorData = [
            'id' => (int) $sender->id,
            'name' => $senderName,
            'fullname' => $senderName,
            'empid' => $sender->empid ?? '',
            'avatar_url' => $senderAvatarUrl,
        ];

        $notifiedUserIds = [];

        // 1. Mentions (@user, @position, @unit, @all, @here, @channel)
        $mentionedAccountIds = [];
        foreach ($resolvedMentions as $m) {
            $type = strtolower($m['type'] ?? '');
            if (in_array($type, ['all', 'channel', 'here'], true)) {
                $allMemberIds = DB::table('conversation_members')
                    ->where('conversation_id', $conversation->id)
                    ->where('account_id', '!=', $sender->id)
                    ->pluck('account_id')
                    ->map(fn ($id) => (int) $id)
                    ->all();
                $mentionedAccountIds = array_merge($mentionedAccountIds, $allMemberIds);
            } elseif (!empty($m['user_ids']) && is_array($m['user_ids'])) {
                foreach ($m['user_ids'] as $uid) {
                    if ((int) $uid !== (int) $sender->id) {
                        $mentionedAccountIds[] = (int) $uid;
                    }
                }
            }
        }
        $mentionedAccountIds = array_values(array_unique($mentionedAccountIds));

        // Filter out accounts that cannot access manager-only channels
        if ($conversation->role === 'manager' && !empty($mentionedAccountIds)) {
            $mayRead = Account::whereIn('id', $mentionedAccountIds)
                ->whereIn('role_access', [1, 2, 7])
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();
            $mentionedAccountIds = array_intersect($mentionedAccountIds, $mayRead);
        }

        foreach ($mentionedAccountIds as $recipientId) {
            $title = (!empty($channelName) && !$isDirect)
                ? "{$senderName} mentioned you in #{$channelName}"
                : "{$senderName} mentioned you in a message";

            try {
                CreateNotificationAction::execute(
                    idacct: (int) $recipientId,
                    type: 'message.mention',
                    category: 'messages',
                    title: $title,
                    body: $previewText,
                    options: [
                        'priority' => 'high',
                        'actor_idacct' => (int) $sender->id,
                        'actor_data' => $actorData,
                        'resource_type' => 'conversation',
                        'resource_id' => (int) $conversation->id,
                        'data' => [
                            'conversation_id' => (int) $conversation->id,
                            'conversation_name' => $channelName,
                            'is_direct' => $isDirect,
                            'is_private' => $isPrivate,
                            'message_id' => (int) $message->id,
                            'reply_to_id' => $message->reply_to_id ? (int) $message->reply_to_id : null,
                            'thread_root_id' => $threadRootId ? (int) $threadRootId : ($message->reply_to_id ? (int) $message->reply_to_id : null),
                            'sender_name' => $senderName,
                            'sender_avatar' => $senderAvatarUrl,
                        ],
                        'dedup_key' => "msg_mention_{$message->id}_{$recipientId}",
                        'broadcast' => true,
                    ]
                );
                $notifiedUserIds[] = (int) $recipientId;
            } catch (\Throwable $e) {
                Log::warning("[SendMessageHandler] Mention notification failed for account [{$recipientId}]: " . $e->getMessage());
            }
        }

        // 2. Direct Messages (1-on-1)
        if ($isDirect) {
            $dmRecipientId = DB::table('conversation_members')
                ->where('conversation_id', $conversation->id)
                ->where('account_id', '!=', $sender->id)
                ->value('account_id');

            if ($dmRecipientId && !in_array((int) $dmRecipientId, $notifiedUserIds, true)) {
                try {
                    CreateNotificationAction::execute(
                        idacct: (int) $dmRecipientId,
                        type: 'message.received',
                        category: 'messages',
                        title: "New message from {$senderName}",
                        body: $previewText,
                        options: [
                            'priority' => 'normal',
                            'actor_idacct' => (int) $sender->id,
                            'actor_data' => $actorData,
                            'resource_type' => 'conversation',
                            'resource_id' => (int) $conversation->id,
                            'data' => [
                                'conversation_id' => (int) $conversation->id,
                                'conversation_name' => $channelName,
                                'is_direct' => true,
                                'is_private' => false,
                                'message_id' => (int) $message->id,
                                'reply_to_id' => $message->reply_to_id ? (int) $message->reply_to_id : null,
                                'thread_root_id' => $threadRootId ? (int) $threadRootId : ($message->reply_to_id ? (int) $message->reply_to_id : null),
                                'sender_name' => $senderName,
                                'sender_avatar' => $senderAvatarUrl,
                            ],
                            'dedup_key' => "msg_dm_{$message->id}_{$dmRecipientId}",
                            'broadcast' => true,
                        ]
                    );
                    $notifiedUserIds[] = (int) $dmRecipientId;
                } catch (\Throwable $e) {
                    Log::warning("[SendMessageHandler] DM notification failed for account [{$dmRecipientId}]: " . $e->getMessage());
                }
            }
        }

        // 3. Thread Replies (Slack behavior: update existing thread notification, do not create duplicate rows)
        if (!empty($message->reply_to_id)) {
            $rootId = $threadRootId ?: (int) $message->reply_to_id;

            // Collect thread participants (root author + previous repliers in this thread), excluding sender
            $threadParticipantIds = Message::where('conversation_id', $conversation->id)
                ->where(function ($q) use ($rootId) {
                    $q->where('id', $rootId)
                      ->orWhere('reply_to_id', $rootId);
                })
                ->where('sender_id', '!=', $sender->id)
                ->pluck('sender_id')
                ->unique()
                ->map(fn ($id) => (int) $id)
                ->all();

            foreach ($threadParticipantIds as $threadParticipantId) {
                // If already notified via mention in this message, avoid duplicate alert
                if (in_array((int) $threadParticipantId, $notifiedUserIds, true)) {
                    continue;
                }

                $title = (!empty($channelName) && !$isDirect)
                    ? "{$senderName} replied to a thread in #{$channelName}"
                    : "{$senderName} replied to a thread";

                try {
                    CreateNotificationAction::execute(
                        idacct: (int) $threadParticipantId,
                        type: 'message.reply',
                        category: 'messages',
                        title: $title,
                        body: $previewText,
                        options: [
                            'priority' => 'normal',
                            'actor_idacct' => (int) $sender->id,
                            'actor_data' => $actorData,
                            'resource_type' => 'conversation',
                            'resource_id' => (int) $conversation->id,
                            'is_actionable' => true,
                            'data' => [
                                'conversation_id' => (int) $conversation->id,
                                'conversation_name' => $channelName,
                                'is_direct' => $isDirect,
                                'is_private' => $isPrivate,
                                'message_id' => (int) $message->id,
                                'reply_to_id' => (int) $message->reply_to_id,
                                'thread_root_id' => (int) $rootId,
                                'sender_name' => $senderName,
                                'sender_avatar' => $senderAvatarUrl,
                            ],
                            // One notification row per thread per recipient: updated as new replies arrive
                            // Group notifications using recipient_id + thread_id + activity_type
                            'dedup_key' => "thread_{$threadParticipantId}_{$rootId}_message.reply",
                            'update_existing' => true,
                            'broadcast' => true,
                        ]
                    );
                    $notifiedUserIds[] = (int) $threadParticipantId;
                } catch (\Throwable $e) {
                    Log::warning("[SendMessageHandler] Thread reply notification failed for account [{$threadParticipantId}]: " . $e->getMessage());
                }
            }
        }
    }
}
