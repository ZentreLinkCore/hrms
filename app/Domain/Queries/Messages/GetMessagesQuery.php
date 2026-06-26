<?php

namespace App\Domain\Queries\Messages;

use App\Domain\Queries\Query;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Support\Carbon;

class GetMessagesQuery extends Query
{
    public static function execute($params = [])
    {
        $user = auth()->user();
        if (!$user) {
            return [];
        }

        $conversationId = $params['conversation_id'] ?? null;
        if (!$conversationId) {
            return [];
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
            return [];
        }

        // Fetch messages for the conversation
        $messagesQuery = Message::where('conversation_id', $conversation->id)
            ->with(['sender', 'reactions', 'attachments', 'parent.sender']);

        $sinceId = $params['since_id'] ?? null;
        if ($sinceId !== null && is_numeric($sinceId)) {
            $messagesQuery->where('id', '>', (int)$sinceId);
        }

        $messages = $messagesQuery->orderBy('created_at', 'asc')->get();

        return $messages->map(function ($msg) use ($user) {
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

            // Format time
            $timeStr = self::formatMessageTime($msg->created_at);

            return [
                'id' => $msg->id,
                'text' => $msg->text,
                'isSent' => (int)$msg->sender_id === (int)$user->id,
                'sender' => (int)$msg->sender_id === (int)$user->id ? 'You' : ($msg->sender ? ($msg->sender->fname . ' ' . $msg->sender->lname) : 'Colleague'),
                'senderId' => $msg->sender_id,
                'senderAvatar' => $msg->sender && $msg->sender->pic ? asset('assets/images/profile/' . $msg->sender->pic) : null,
                'time' => $timeStr,
                'read' => true,
                'replyTo' => $msg->parent ? [
                    'id' => $msg->parent->id,
                    'text' => $msg->parent->text,
                    'sender' => (int)$msg->parent->sender_id === (int)$user->id ? 'You' : ($msg->parent->sender ? ($msg->parent->sender->fname . ' ' . $msg->parent->sender->lname) : 'Colleague')
                ] : null,
                'reactions' => $reactionsGrouped,
                'attachments' => $msg->attachments->map(function ($att) {
                    return [
                        'id' => $att->id,
                        'name' => $att->name,
                        'size' => $att->size,
                        'type' => $att->type,
                        'path' => $att->path
                    ];
                })->all(),
                'linkedTicket' => $msg->linked_ticket_id ? [
                    'id' => $msg->linked_ticket_id,
                    'type' => $msg->linked_ticket_type,
                    'title' => $msg->linked_ticket_title,
                    'status' => $msg->linked_ticket_status,
                    'statusColor' => $msg->linked_ticket_status_color
                ] : null
            ];
        })->all();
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
