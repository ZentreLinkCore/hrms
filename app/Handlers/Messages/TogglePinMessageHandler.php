<?php

namespace App\Handlers\Messages;

use App\Handlers\Handler;
use App\Events\Messages\MessagePinUpdated;
use App\Models\Conversation;
use App\Models\Message;
use App\Queries\Messages\GetMessagesQuery;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TogglePinMessageHandler extends Handler
{
    public static function execute($params = [])
    {
        $user = auth()->user();
        if (!$user) {
            throw new \Exception('Unauthenticated', 401);
        }

        $conversationId = $params['conversation_id'] ?? null;
        $messageId = $params['message_id'] ?? null;

        if (!$conversationId || !$messageId) {
            throw new \Exception('Conversation ID and Message ID are required', 400);
        }

        if (!Conversation::isVisibleTo($conversationId, $user)) {
            throw new \Exception('Conversation not found', 404);
        }

        return DB::transaction(function () use ($user, $conversationId, $messageId) {
            // Locked for the toggle: two taps at once read the same flag, and each would write the same result
            // and announce it. The second one waits, then sees the first one's value and undoes it.
            $message = Message::where('conversation_id', $conversationId)
                ->with(['sender', 'reactions.user:id,fname,lname', 'attachments', 'parent.sender'])
                ->lockForUpdate()
                ->find($messageId);

            if (!$message) {
                throw new \Exception('Message not found', 404);
            }

            if ($message->is_deleted || $message->text === 'This message was deleted.') {
                throw new \Exception('Cannot pin a deleted message', 400);
            }

            $nextPinned = !$message->is_pinned;
            $message->is_pinned = $nextPinned;
            $message->pinned_at = $nextPinned ? now() : null;
            $message->pinned_by = $nextPinned ? $user->id : null;
            $message->save();

            $formatted = GetMessagesQuery::formatMessage($message, $user, 0);

            $pinnedAt = $message->pinned_at ? $message->pinned_at->toIso8601String() : null;
            $pinnedBy = $nextPinned ? ['id' => (int) $user->id, 'name' => trim($user->fname . ' ' . $user->lname)] : null;

            // Both announcements leave only once the pin is committed: inside the transaction they would reach
            // clients for a change a later failure rolls back, and hold the row lock for the network calls.
            DB::afterCommit(function () use ($conversationId, $messageId, $nextPinned, $pinnedAt, $pinnedBy, $user) {
                // Real-time pin update to all conversation members: flags only, the same for every subscriber
                try {
                    broadcast(new MessagePinUpdated(
                        conversationId: (int) $conversationId,
                        messageId: (int) $messageId,
                        isPinned: $nextPinned,
                        pinnedAt: $pinnedAt,
                        pinnedBy: $pinnedBy
                    ));
                } catch (\Throwable $e) {
                    Log::warning('[TogglePinMessageHandler] MessagePinUpdated broadcast failed: ' . $e->getMessage());
                }

                // Record system event in the channel / conversation so it appears in the chat stream
                try {
                    \App\Actions\Messages\RecordSystemEventAction::execute([
                        'conversation_id' => (int) $conversationId,
                        'event_type'      => $nextPinned ? 'message_pinned' : 'message_unpinned',
                        'actor_id'        => (int) $user->id,
                        'metadata'        => [
                            'message_id' => (int) $messageId,
                            'is_pinned'  => $nextPinned,
                        ],
                    ]);
                } catch (\Throwable $e) {
                    Log::warning('[TogglePinMessageHandler] RecordSystemEventAction failed: ' . $e->getMessage());
                }
            });

            return $formatted;
        });
    }
}
