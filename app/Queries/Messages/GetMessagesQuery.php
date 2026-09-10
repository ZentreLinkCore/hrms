<?php

namespace App\Queries\Messages;

use App\Queries\Query;
use App\Models\Conversation;
use App\Models\Message;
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
        $conversation = Conversation::where(function ($query) use ($user) {
            $query->whereHas('members', function ($mQuery) use ($user) {
                $mQuery->where('account_id', $user->id);
            })
            ->orWhere('type', 'channel')
            ->orWhere('type', 'announcement');
        })
        ->find($conversationId);

        if (!$conversation) {
            return [
                'messages' => [],
                'has_more' => false,
                'max_other_read_id' => 0,
            ];
        }

        // Fetch messages for the conversation
        $messagesQuery = Message::where('conversation_id', $conversation->id)
            ->with(['sender', 'reactions', 'attachments', 'parent.sender']);

        $sinceId  = $params['since_id'] ?? null;
        $beforeId = $params['before_id'] ?? null;
        $limit    = isset($params['limit']) && is_numeric($params['limit']) ? max(1, (int)$params['limit']) : 25;

        $hasMore = false;

        if ($sinceId !== null && is_numeric($sinceId)) {
            // Fetch newly arrived messages since the given message ID (for polling)
            $messages = $messagesQuery->where('id', '>', (int)$sinceId)
                ->orderBy('id', 'asc')
                ->limit(50)
                ->get();
            $hasMore = false;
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

        $formattedMessages = $messages->map(function ($msg) use ($user, $maxOtherReadId) {
            // Check if user reacted
            $reactionsGrouped = $msg->reactions->groupBy('emoji')->map(function ($group) use ($user) {
                $reactors = $group->map(function ($rx) use ($user) {
                    if ((int) $rx->account_id === (int) $user->id) {
                        return 'You';
                    }
                    return $rx->user
                        ? ($rx->user->fname . ' ' . $rx->user->lname)
                        : 'Someone';
                })->values()->all();

                return [
                    'emoji'       => $group->first()->emoji,
                    'count'       => $group->count(),
                    'userReacted' => $group->contains(fn($rx) => (int)$rx->account_id === (int)$user->id),
                    'reactors'    => $reactors,
                ];
            })->values()->all();

            // Format time (clean 12h format for message bubbles)
            $timeStr = $msg->created_at ? $msg->created_at->format('g:i A') : '';

            $isSentByMe = (int)$msg->sender_id === (int)$user->id;
            $isRead = $isSentByMe ? ($maxOtherReadId >= $msg->id) : true;
            $isDeleted = (bool) ($msg->is_deleted || $msg->text === 'This message was deleted.' || $msg->text === 'You deleted this message');
            $displayText = $isDeleted ? ($isSentByMe ? 'You deleted this message' : 'This message was deleted') : $msg->text;
            $isEdited = !$isDeleted && (bool) ($msg->is_edited || ($msg->updated_at && $msg->created_at && $msg->updated_at->diffInSeconds($msg->created_at) > 1));

            return [
                'id' => $msg->id,
                'text' => $displayText,
                'isSent' => $isSentByMe,
                'isDeleted' => $isDeleted,
                'sender' => $isSentByMe ? 'You' : ($msg->sender ? ($msg->sender->fname . ' ' . $msg->sender->lname) : 'Colleague'),
                'senderId' => $msg->sender_id,
                'senderAvatar' => $msg->sender && $msg->sender->pic ? asset('assets/images/profile/' . $msg->sender->pic) : null,
                'time' => $timeStr,
                'created_at' => $msg->created_at ? $msg->created_at->toIso8601String() : null,
                'edited' => $isEdited,
                'read' => $isRead,
                'replyTo' => $isDeleted ? null : ($msg->parent ? [
                    'id' => $msg->parent->id,
                    'text' => $msg->parent->text,
                    'sender' => (int)$msg->parent->sender_id === (int)$user->id ? 'You' : ($msg->parent->sender ? ($msg->parent->sender->fname . ' ' . $msg->parent->sender->lname) : 'Colleague')
                ] : null),
                'reactions' => $isDeleted ? [] : $reactionsGrouped,
                'attachments' => $isDeleted ? [] : $msg->attachments->map(function ($att) {
                    return [
                        'id'   => $att->id,
                        'name' => $att->name,
                        'size' => $att->size,
                        'type' => $att->type,
                        'path' => $att->path,
                        'url'  => $att->path ? (str_starts_with($att->path, 'http') ? $att->path : asset($att->path)) : null,
                    ];
                })->all(),
                'linkedTicket' => (!$isDeleted && $msg->linked_ticket_id) ? [
                    'id' => $msg->linked_ticket_id,
                    'type' => $msg->linked_ticket_type,
                    'title' => $msg->linked_ticket_title,
                    'status' => $msg->linked_ticket_status,
                    'statusColor' => $msg->linked_ticket_status_color
                ] : null
            ];
        })->all();

        return [
            'messages'          => $formattedMessages,
            'has_more'          => $hasMore,
            'max_other_read_id' => $maxOtherReadId,
        ];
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
}
