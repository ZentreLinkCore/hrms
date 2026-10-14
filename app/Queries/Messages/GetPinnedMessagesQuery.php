<?php

namespace App\Queries\Messages;

use App\Queries\Query;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;

class GetPinnedMessagesQuery extends Query
{
    /** The most recently pinned messages returned for one conversation. */
    private const MAX_PINNED = 100;

    public static function execute($params = [])
    {
        $user = Auth::user();
        if (!$user) {
            return [];
        }

        $conversationId = $params['conversation_id'] ?? null;
        if (!$conversationId) {
            return [];
        }

        $conversation = Conversation::visibleTo($user)->find($conversationId);
        if (!$conversation) {
            return [];
        }

        $pinnedMessages = Message::where('conversation_id', $conversation->id)
            ->where('is_pinned', true)
            ->where(function ($delQuery) {
                if (\Illuminate\Support\Facades\Schema::hasColumn('messages', 'is_deleted')) {
                    $delQuery->where('is_deleted', false);
                }
                $delQuery->where('text', '!=', 'This message was deleted.')
                    ->where('text', '!=', 'You deleted this message');
            })
            ->with(['sender', 'reactions.user:id,fname,lname', 'attachments', 'parent.sender'])
            ->orderBy('pinned_at', 'desc')
            ->orderBy('id', 'desc')
            ->limit(self::MAX_PINNED)
            ->get();

        return $pinnedMessages->map(function ($msg) use ($user) {
            return GetMessagesQuery::formatMessage($msg, $user, 0);
        })->values()->all();
    }
}
