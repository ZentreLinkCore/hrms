<?php

namespace App\Handlers\Messages;

use App\Handlers\Handler;
use App\Models\Conversation;
use App\Models\Message;
use App\Events\Messages\UnreadCountUpdated;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EditMessageHandler extends Handler
{
    /**
     * Edit a message sent by the authenticated user, in a conversation they can still read and, for a
     * channel, still belong to. A system event ("X was removed from #ops") is never editable, even by the
     * actor whose name it carries.
     *
     * @param  array  $params  {conversation_id, message_id, text, mentions}
     * @return array
     * @throws \Exception 401 unauthenticated, 400 ids missing, 422 empty or too long, 404 conversation or
     *                    message not found (or a system event), 403 not the sender or not a member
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

        // The same limit a send has
        if (mb_strlen($text) > SendMessageHandler::MAX_TEXT_LENGTH) {
            throw new \Exception('A message cannot exceed ' . SendMessageHandler::MAX_TEXT_LENGTH . ' characters.', 422);
        }

        // Edit only where you can read, as sending does: 404, so a guessed id is not confirmed
        $conversation = Conversation::visibleTo($user)->find($conversationId);
        if (!$conversation) {
            throw new \Exception('Conversation not found', 404);
        }

        // Verify message belongs to this conversation
        $message = Message::where('id', $messageId)
            ->where('conversation_id', $conversationId)
            ->first();

        if (!$message) {
            throw new \Exception('Message not found in this conversation', 404);
        }

        // A system event is a row authored by whoever triggered it, so "only the sender" would let that
        // person rewrite the channel's audit trail.
        if (!empty($message->system_event)) {
            throw new \Exception('Message not found in this conversation', 404);
        }

        // Security check: only the sender can edit their message
        if ((int)$message->sender_id !== (int)$user->id) {
            throw new \Exception('You can only edit your own messages', 403);
        }

        // A channel takes posts from its members only (SendMessageHandler): a person who left or was
        // removed does not keep editing what they said there. Only a channel flagged is_system is exempt;
        // a name such as "General" never makes one.
        if ($conversation->type === 'channel' && empty($conversation->is_system)) {
            $isMember = DB::table('conversation_members')
                ->where('conversation_id', $conversationId)
                ->where('account_id', $user->id)
                ->exists();
            if (!$isMember) {
                throw new \Exception('You must join this channel before editing messages.', 403);
            }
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
            ->visible()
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
