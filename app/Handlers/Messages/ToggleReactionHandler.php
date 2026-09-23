<?php

namespace App\Handlers\Messages;

use App\Handlers\Handler;
use App\Events\Messages\ReactionUpdated;
use App\Models\Message;
use App\Models\MessageReaction;
use Illuminate\Support\Facades\Cache;

class ToggleReactionHandler extends Handler
{
    /**
     * Toggle a reaction for the authenticated user on a given message.
     *
     * @param  array  $params  {conversation_id, message_id, emoji}
     * @return array           {reactions: formatted reactions array with reactor names, version: int}
     * @throws \Exception
     */
    public static function execute($params = []): array
    {
        $user           = auth()->user();
        $conversationId = (int) ($params['conversation_id'] ?? 0);
        $messageId      = (int) ($params['message_id'] ?? 0);
        $emoji          = trim($params['emoji'] ?? '');

        if (!$user) {
            throw new \Exception('Unauthenticated', 401);
        }

        if (!$conversationId || !$messageId || !$emoji) {
            throw new \Exception('conversation_id, message_id and emoji are required', 400);
        }

        // Verify message belongs to this conversation (security: prevent cross-conversation reactions)
        $message = Message::where('id', $messageId)
            ->where('conversation_id', $conversationId)
            ->firstOrFail();

        // Toggle: delete if exists, create if not
        $existing = MessageReaction::where('message_id', $messageId)
            ->where('account_id', $user->id)
            ->where('emoji', $emoji)
            ->first();

        if ($existing) {
            $existing->delete();
        } else {
            MessageReaction::create([
                'message_id' => $messageId,
                'account_id' => $user->id,
                'emoji'      => $emoji,
            ]);
        }

        $message->touch();

        // Re-fetch all reactions for this message with user eager-loaded
        // (single query with eager load — avoids N+1)
        $reactions = MessageReaction::where('message_id', $messageId)
            ->with('user:id,fname,lname')
            ->get();

        $formatted = self::formatReactions($reactions, $user->id);

        // Monotonic per-message counter so clients can tell a stale/delayed
        // snapshot (this toggle's own confirm, or another member's broadcast,
        // racing with something more recent) apart from the current truth —
        // see useChatRoom.ts's toggleReaction / .ReactionUpdated listener.
        $version = Cache::increment("reaction_version_{$messageId}");

        // Broadcast to all conversation subscribers so every tab updates in real-time
        broadcast(new ReactionUpdated($conversationId, $messageId, $formatted, $version));

        return [
            'reactions' => $formatted,
            'version'   => $version,
        ];
    }

    /**
     * Group reactions by emoji and build the frontend-ready array.
     * Each group includes: emoji, count, userReacted (for current user), reactors (names list).
     */
    public static function formatReactions($reactions, int $currentUserId): array
    {
        return $reactions
            ->groupBy('emoji')
            ->map(function ($group) use ($currentUserId) {
                $reactors = $group->map(function ($rx) use ($currentUserId) {
                    if ((int) $rx->account_id === $currentUserId) {
                        return 'You';
                    }
                    return $rx->user
                        ? ($rx->user->fname . ' ' . $rx->user->lname)
                        : 'Someone';
                })->values()->all();

                $userIds = $group->pluck('account_id')->map(fn($id) => (int)$id)->values()->all();
                $reactorList = $group->map(function ($rx) {
                    return [
                        'id'   => (int) $rx->account_id,
                        'name' => $rx->user ? ($rx->user->fname . ' ' . $rx->user->lname) : 'Someone',
                    ];
                })->values()->all();

                return [
                    'emoji'       => $group->first()->emoji,
                    'count'       => $group->count(),
                    'userReacted' => $group->contains(fn($rx) => (int) $rx->account_id === $currentUserId),
                    'reactors'    => $reactors,  // e.g. ['You', 'Juan Dela Cruz', 'Maria Santos']
                    'userIds'     => $userIds,
                    'reactorList' => $reactorList,
                ];
            })
            ->values()
            ->all();
    }
}
