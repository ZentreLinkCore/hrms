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
    public static function execute($params = [])
    {
        $user = Auth::user();
        $conversationId = $params['conversation_id'] ?? null;
        $rootId = $params['root_id'] ?? null;

        if (!$user || !$conversationId || !$rootId) {
            return ['root' => null, 'replies' => []];
        }

        // Same visibility rule as the conversation itself: a member, or anyone
        // for a public channel / announcement.
        $conversation = Conversation::where(function ($query) use ($user) {
            $query->whereHas('members', function ($mQuery) use ($user) {
                $mQuery->where('account_id', $user->id);
            })
            ->orWhere(function ($chQuery) {
                $chQuery->where('type', 'channel');
                if (\Illuminate\Support\Facades\Schema::hasColumn('conversations', 'is_private')) {
                    $chQuery->where('is_private', false);
                }
            })
            ->orWhere('type', 'announcement');
        })
        ->find($conversationId);

        if (!$conversation) {
            return ['root' => null, 'replies' => []];
        }

        $root = Message::where('conversation_id', $conversation->id)
            ->with(['sender', 'reactions', 'attachments', 'parent.sender'])
            ->find($rootId);

        if (!$root) {
            return ['root' => null, 'replies' => []];
        }

        $replies = Message::where('conversation_id', $conversation->id)
            ->where('reply_to_id', $root->id)
            ->with(['sender', 'reactions', 'attachments', 'parent.sender'])
            ->orderBy('id', 'asc')
            ->get();

        // Read receipts are a room-level concept; reuse the same figure the
        // conversation list uses so a reply's tick marks agree with the room.
        $maxOtherReadId = (int) \Illuminate\Support\Facades\DB::table('conversation_members')
            ->where('conversation_id', $conversation->id)
            ->where('account_id', '!=', $user->id)
            ->max('last_read_message_id');

        $rootStats = GetMessagesQuery::threadStatsFor([$root->id]);

        return [
            'root' => GetMessagesQuery::formatMessage(
                $root,
                $user,
                $maxOtherReadId,
                $rootStats[$root->id] ?? null
            ),
            'replies' => $replies->map(function ($reply) use ($user, $maxOtherReadId) {
                return GetMessagesQuery::formatMessage($reply, $user, $maxOtherReadId);
            })->all(),
        ];
    }
}
