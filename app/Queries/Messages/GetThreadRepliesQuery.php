<?php

namespace App\Queries\Messages;

use App\Queries\Query;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;

/**
 * Replies belonging to one thread root.
 *
 * Deliberately thin: the membership check and the message shaping both live in
 * GetMessagesQuery and are reused here rather than copied, so a reply renders
 * identically whether it is read in the room or inside its thread.
 */
class GetThreadRepliesQuery extends Query
{
    /** The newest replies returned for one thread (and the most loaded per reply level). */
    private const MAX_REPLIES = 500;

    public static function execute($params = [])
    {
        $user = Auth::user();
        $conversationId = $params['conversation_id'] ?? null;
        $rootId = $params['root_id'] ?? null;
        $findOriginalRoot = (bool) ($params['original_root'] ?? false);

        if (!$user || !$conversationId || !$rootId) {
            return ['root' => null, 'replies' => []];
        }

        // Same visibility rule as the conversation itself: a member, or anyone
        // for a public channel / announcement.
        $conversation = Conversation::visibleTo($user)->find($conversationId);

        if (!$conversation) {
            return ['root' => null, 'replies' => []];
        }

        $root = Message::where('conversation_id', $conversation->id)
            ->where(function ($delQuery) {
                if (\Illuminate\Support\Facades\Schema::hasColumn('messages', 'is_deleted')) {
                    $delQuery->where('is_deleted', false);
                }
                $delQuery->where('text', '!=', 'This message was deleted.')
                    ->where('text', '!=', 'You deleted this message');
            })
            ->with(['sender', 'reactions.user:id,fname,lname', 'attachments', 'parent.sender'])
            ->find($rootId);

        if (!$root) {
            return ['root' => null, 'replies' => []];
        }

        if ($findOriginalRoot) {
            // Climb up the reply_to_id chain to the top-most root message of this thread
            $visitedIds = [$root->id];
            while ($root->reply_to_id !== null) {
                $parent = Message::where('conversation_id', $conversation->id)
                    ->where(function ($delQuery) {
                        if (\Illuminate\Support\Facades\Schema::hasColumn('messages', 'is_deleted')) {
                            $delQuery->where('is_deleted', false);
                        }
                        $delQuery->where('text', '!=', 'This message was deleted.')
                            ->where('text', '!=', 'You deleted this message');
                    })
                    ->with(['sender', 'reactions.user:id,fname,lname', 'attachments', 'parent.sender'])
                    ->find($root->reply_to_id);

                if (!$parent || in_array($parent->id, $visitedIds, true)) {
                    break;
                }
                $visitedIds[] = $parent->id;
                $root = $parent;
            }
        }

        // Collect all replies belonging to this thread tree (direct and sub-replies)
        $threadMessageIds = [$root->id];
        $currentParentIds = [$root->id];
        $allReplies = collect();

        while (!empty($currentParentIds)) {
            $childReplies = Message::where('conversation_id', $conversation->id)
                ->whereIn('reply_to_id', $currentParentIds)
                ->whereNotIn('id', $threadMessageIds)
                ->where(function ($delQuery) {
                    if (\Illuminate\Support\Facades\Schema::hasColumn('messages', 'is_deleted')) {
                        $delQuery->where('is_deleted', false);
                    }
                    $delQuery->where('text', '!=', 'This message was deleted.')
                        ->where('text', '!=', 'You deleted this message');
                })
                ->with(['sender', 'reactions.user:id,fname,lname', 'attachments', 'parent.sender'])
                ->orderByDesc('id')
                ->limit(self::MAX_REPLIES)
                ->get();

            if ($childReplies->isEmpty()) {
                break;
            }

            foreach ($childReplies as $child) {
                $threadMessageIds[] = $child->id;
                $allReplies->push($child);
            }
            $currentParentIds = $childReplies->pluck('id')->all();
        }

        $replies = $allReplies->sortBy('id')->values();
        // A thread is bounded: the newest replies are returned and `has_more` says there are older ones.
        $hasMoreReplies = $replies->count() > self::MAX_REPLIES;
        if ($hasMoreReplies) {
            $replies = $replies->slice(-self::MAX_REPLIES)->values();
        }

        // Read receipts are a room-level concept; reuse the same figure the
        // conversation list uses so a reply's tick marks agree with the room.
        $maxOtherReadId = (int) \Illuminate\Support\Facades\DB::table('conversation_members')
            ->where('conversation_id', $conversation->id)
            ->where('account_id', '!=', $user->id)
            ->max('last_read_message_id');

        $rootStats = GetMessagesQuery::threadStatsFor([$root->id]);
        $replyStats = GetMessagesQuery::threadStatsFor($replies->pluck('id')->all());

        return [
            'root' => GetMessagesQuery::formatMessage(
                $root,
                $user,
                $maxOtherReadId,
                $rootStats[$root->id] ?? null
            ),
            'replies' => $replies->map(function ($reply) use ($user, $maxOtherReadId, $replyStats) {
                return GetMessagesQuery::formatMessage(
                    $reply,
                    $user,
                    $maxOtherReadId,
                    $replyStats[$reply->id] ?? null
                );
            })->all(),
            'has_more' => $hasMoreReplies,
            // The thread's own read positions - independent of the conversation's.
            'read_receipts' => GetMessagesQuery::readReceiptsFor(
                (int) $conversation->id,
                (int) $user->id,
                (int) $root->id
            ),
        ];
    }
}
