<?php

namespace App\Handlers\Messages;

use App\Handlers\Handler;
use App\Models\Message;
use App\Events\Messages\UnreadCountUpdated;
use Illuminate\Support\Facades\Auth;

class EditMessageHandler extends Handler
{
    /**
     * Edit a message sent by the authenticated user.
     *
     * @param  array  $params  {conversation_id, message_id, text}
     * @return array
     * @throws \Exception
     */
    public static function execute($params = []): array
    {
        $user           = Auth::user();
        $conversationId = (int) ($params['conversation_id'] ?? 0);
        $messageId      = (int) ($params['message_id'] ?? 0);
        $text           = trim($params['text'] ?? '');

        if (!$user) {
            throw new \Exception('Unauthenticated', 401);
        }

        if (!$conversationId || !$messageId) {
            throw new \Exception('conversation_id and message_id are required', 400);
        }

        if (empty($text)) {
            throw new \Exception('Message text cannot be empty', 422);
        }

        // Verify message belongs to this conversation
        $message = Message::where('id', $messageId)
            ->where('conversation_id', $conversationId)
            ->first();

        if (!$message) {
            throw new \Exception('Message not found in this conversation', 404);
        }

        // Security check: only the sender can edit their message
        if ((int)$message->sender_id !== (int)$user->id) {
            throw new \Exception('You can only edit your own messages', 403);
        }

        $message->text = $text;
        $message->is_edited = true;
        $message->updated_at = now();

        $mentionsParam = $params['mentions'] ?? [];
        $resolvedMentions = \App\Actions\Messages\ResolveMentionsAction::execute([
            'mentions'        => $mentionsParam,
            'text'            => $text,
            'conversation_id' => $conversationId,
        ]);
        $message->mentions = !empty($resolvedMentions) ? $resolvedMentions : null;

        $message->save();

        // If this message was the latest in the conversation, update unread / last message preview
        $latestMessage = Message::where('conversation_id', $conversationId)
            ->where(function ($delQuery) {
                if (\Illuminate\Support\Facades\Schema::hasColumn('messages', 'is_deleted')) {
                    $delQuery->where('is_deleted', false);
                }
                $delQuery->where('text', '!=', 'This message was deleted.')
                    ->where('text', '!=', 'You deleted this message');
            })
            ->orderBy('id', 'desc')
            ->first();

        if ($latestMessage && $latestMessage->id === $message->id) {
            $timeStr = $message->created_at ? $message->created_at->format('h:i A') : '';
            $cleaned = \App\Queries\Messages\GetConversationsQuery::stripCodeBlocks($text);
            try {
                broadcast(new UnreadCountUpdated(
                    userId: $user->id,
                    conversationId: $conversationId,
                    unreadCount: 0,
                    lastMessage: mb_substr($cleaned ?: $text, 0, 80),
                    lastMessageTime: $timeStr,
                    lastMessageSent: true,
                    isThreadReply: !empty($message->reply_to_id)
                ));
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('[EditMessageHandler] UnreadCountUpdated broadcast failed: ' . $e->getMessage());
            }
        }

        return [
            'id'      => $message->id,
            'text'    => $message->text,
            'edited'  => true,
            'time'    => $message->created_at ? $message->created_at->format('g:i A') : '',
        ];
    }
}
