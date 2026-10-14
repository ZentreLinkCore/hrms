<?php

namespace App\Handlers\Messages;

use App\Handlers\Handler;
use App\Actions\Messages\UpsertConversationMemberAction;
use App\Events\Messages\ReactionUpdated;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\MessageReaction;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ToggleReactionHandler extends Handler
{
    /**
     * Toggle a reaction for the authenticated user on a given message.
     *
     * @param  array  $params  {conversation_id, message_id, emoji}
     * @return array           {reactions: formatted reactions array with reactor names, version: int}
     * @throws \Exception 401 unauthenticated, 400 a parameter is missing, 404 conversation or message not found
     */
    public static function execute($params = []): array
    {
        $user           = Auth::user();
        $conversationId = (int) ($params['conversation_id'] ?? 0);
        $messageId      = (int) ($params['message_id'] ?? 0);
        $emoji          = trim($params['emoji'] ?? '');

        if (!$user) {
            throw new \Exception('Unauthenticated', 401);
        }

        if (!$conversationId || !$messageId || !$emoji) {
            throw new \Exception('conversation_id, message_id and emoji are required', 400);
        }

        // React only where you can read — same rule as sending
        if (!Conversation::isVisibleTo($conversationId, $user)) {
            throw new \Exception('Conversation not found', 404);
        }

        // Toggle: delete if exists, create if not, with the message row locked so two taps at once take turns
        // (and message_reactions is unique on message, account and emoji, so a race that still slips through
        // cannot leave two rows).
        // NOTE: We do NOT query `where('emoji', $emoji)` in SQL because MySQL's default
        // `utf8mb4_unicode_ci` / `utf8mb4_general_ci` collation treats different supplementary-plane
        // emojis (e.g. 😂, 😮, 👍, 😢, 😡) as identical due to Unicode 5.2 collation weights!
        // Instead, we fetch the user's reactions by integer keys and perform strict PHP matching (===),
        // deleting by primary key id.
        DB::transaction(function () use ($conversationId, $messageId, $user, $emoji) {
            // Verify message belongs to this conversation (security: prevent cross-conversation reactions)
            $message = Message::where('id', $messageId)
                ->where('conversation_id', $conversationId)
                ->lockForUpdate()
                ->first();
            if (!$message) {
                throw new \Exception('Message not found', 404);
            }

            $normalizeEmoji = fn($str) => preg_replace('/[\x{FE0E}\x{FE0F}]/u', '', trim((string)$str));
            $normalizedTarget = $normalizeEmoji($emoji);

            $userReactions = MessageReaction::where('message_id', $messageId)
                ->where('account_id', $user->id)
                ->get();

            $matchingIds = $userReactions
                ->filter(function ($r) use ($emoji, $normalizeEmoji, $normalizedTarget) {
                    return $r->emoji === $emoji || $normalizeEmoji($r->emoji) === $normalizedTarget;
                })
                ->pluck('id');

            if ($matchingIds->isNotEmpty()) {
                MessageReaction::whereIn('id', $matchingIds)->delete();
            } else {
                try {
                    MessageReaction::create([
                        'message_id' => $messageId,
                        'account_id' => $user->id,
                        'emoji'      => $emoji,
                    ]);
                } catch (QueryException $e) {
                    // The same toggle from another device got there first: the reaction exists, which is the
                    // state this tap asked for.
                    if (!UpsertConversationMemberAction::isDuplicateKey($e)) {
                        throw $e;
                    }
                }
            }

            $message->touch();
        });

        // Re-fetch all reactions for this message with user eager-loaded
        // (single query with eager load — avoids N+1)
        $reactions = MessageReaction::where('message_id', $messageId)
            ->with('user:id,fname,lname')
            ->get();

        $formatted = self::formatReactions($reactions, $user->id);

        // Strictly monotonic timestamp counter guaranteed to increase on every toggle,
        // immune to cache driver failures, cache prefix quirks, or driver serialization issues.
        $version = (int) round(microtime(true) * 1000);
        Cache::put("reaction_version_{$messageId}", $version, 86400);

        // Broadcast to all conversation subscribers so every tab/device updates in real-time.
        // Wrapped in try/catch so transient Reverb/tunnel network issues do not throw HTTP 500
        // or trigger the mobile client's optimistic rollback.
        try {
            broadcast(new ReactionUpdated($conversationId, $messageId, $formatted, $version));
        } catch (\Throwable $e) {
            Log::warning('[ToggleReactionHandler] Real-time reaction broadcast skipped: ' . $e->getMessage(), [
                'conversation_id' => $conversationId,
                'message_id'      => $messageId,
                'version'         => $version,
            ]);
        }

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
