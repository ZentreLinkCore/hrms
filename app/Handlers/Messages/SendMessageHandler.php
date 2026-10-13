<?php

namespace App\Handlers\Messages;

use App\Handlers\Handler;
use App\Events\Messages\MessageSent;
use App\Events\Messages\UnreadCountUpdated;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\MessageAttachment;
use App\Queries\Messages\GetMessagesQuery;
use App\Actions\Messages\AdvanceThreadReadAction;
use App\Actions\Messages\ResolveMentionsAction;
use App\Actions\Messages\UpsertConversationMemberAction;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SendMessageHandler extends Handler
{
    /** A send carrying the same client_id is a replay for this long after the first one. */
    private const REPLAY_WINDOW_SECONDS = 2;

    private const MAX_TEXT_LENGTH = 4000;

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
        if ($targetConversation && ($targetConversation->type === 'announcement' || strtolower(trim($targetConversation->name)) === 'company announcements')) {
            $isAdmin = in_array((int)$user->role_access, [1, 2, 4, 7]);
            $isCreator = $targetConversation->created_by && (int)$targetConversation->created_by === (int)$user->id;
            if (!$isAdmin && !$isCreator) {
                throw new \Exception('Permission denied. Company Announcements is a broadcast-only channel.', 403);
            }
        }

        if ($targetConversation && $targetConversation->type === 'channel' && empty($targetConversation->is_system) && strtolower(trim($targetConversation->name)) !== 'general') {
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

            // Check if ticket is explicitly passed or text contains Ticket references to auto-link
            $linkedTicket = (!empty($linkedTicketParam) && is_array($linkedTicketParam))
                ? $linkedTicketParam
                : self::parseTicketLinks($text);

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
                'mentions' => !empty($resolvedMentions) ? $resolvedMentions : null,
            ]);

            // Clear typing state in Cache and broadcast typing stopped immediately
            Cache::forget("typing_{$conversationId}_{$user->id}");
            if ($replyToId) {
                Cache::forget("typing_{$conversationId}_{$replyToId}_{$user->id}");
            }
            $userName = trim($user->fname . ' ' . $user->lname);
            try {
                broadcast(new \App\Events\Messages\UserTyping((int)$conversationId, (int)$user->id, $userName, $replyToId, false));
            } catch (\Throwable $e) {
                Log::warning('[SendMessageHandler] UserTyping broadcast failed: ' . $e->getMessage());
            }

            // Save attachments
            foreach ($attachments as $att) {
                MessageAttachment::create([
                    'message_id' => $message->id,
                    'name' => $att['name'] ?? 'attachment.dat',
                    'size' => $att['size'] ?? '0 KB',
                    'type' => $att['type'] ?? 'file',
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

            // ── Broadcast: notify all conversation subscribers of new message ──────
            try {
                broadcast(new MessageSent($conversationId, $formattedMessage));
            } catch (\Throwable $e) {
                Log::warning('[SendMessageHandler] MessageSent broadcast failed: ' . $e->getMessage());
            }

            // ── Broadcast: update unread badge + sidebar preview for each member ──
            $conversation = Conversation::with('members')->find($conversationId);
            if ($conversation) {
                $previewText = 'Sent a message';
                if (!empty(trim($text))) {
                    $cleaned = \App\Queries\Messages\GetConversationsQuery::stripCodeBlocks($text);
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

                $isThreadReply = !empty($message->reply_to_id);

                $conversation->touch();
                // Also update the sender's last_read cache/DB and notify their other sessions/navbar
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

                $otherMembers = $conversation->members
                    ->filter(fn($m) => (int)$m->id !== (int)$user->id);

                foreach ($otherMembers as $member) {
                    // Compute this member's current total unread count
                    $lastReadId = (int) Cache::get("last_read_{$conversationId}_{$member->id}", 0);
                    $unreadForThisConv = Message::where('conversation_id', $conversationId)
                        ->where('id', '>', $lastReadId)
                        ->where('sender_id', '!=', $member->id)
                        ->count();

                    try {
                        broadcast(new UnreadCountUpdated(
                            userId: $member->id,
                            conversationId: $conversationId,
                            unreadCount: $unreadForThisConv,
                            lastMessage: $previewText,
                            lastMessageTime: $timeStr,
                            lastMessageSent: false, // from recipient's perspective
                            isThreadReply: $isThreadReply
                        ));
                    } catch (\Throwable $e) {
                        Log::warning('[SendMessageHandler] Recipient UnreadCountUpdated broadcast failed: ' . $e->getMessage());
                    }
                }
            }

            return $formattedMessage;
        });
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

    private static function parseTicketLinks($text)
    {
        // Matches patterns like #LV-2026-001, #ATT-2026-104, #PAY-2026-088
        if (preg_match('/#(LV|ATT|PAY)-2026-\d+/', $text, $matches)) {
            $ticketId = ltrim($matches[0], '#');
            $prefix = $matches[1];

            if ($prefix === 'LV') {
                return [
                    'id' => $ticketId,
                    'type' => 'leave',
                    'title' => 'Sick Leave Request (' . $ticketId . ')',
                    'status' => 'Pending Approval',
                    'status_color' => 'amber'
                ];
            } elseif ($prefix === 'ATT') {
                return [
                    'id' => $ticketId,
                    'type' => 'attendance',
                    'title' => 'Shift Log Adjustment Dispute (' . $ticketId . ')',
                    'status' => 'In Progress',
                    'status_color' => 'blue'
                ];
            } elseif ($prefix === 'PAY') {
                return [
                    'id' => $ticketId,
                    'type' => 'payroll',
                    'title' => 'OT Adjustments (' . $ticketId . ')',
                    'status' => 'Resolved',
                    'status_color' => 'green'
                ];
            }
        }

        return [];
    }
}
