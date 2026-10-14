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

    /** The pinned messages of a conversation, as the endpoint sends them (a plain list). */
    public static function execute($params = [])
    {
        return self::page($params)['messages'];
    }

    /**
     * The same list with whether older pins were left out of it: `has_more` is true when the conversation
     * holds more than the 100 most recent pins.
     *
     * @return array{messages: array<int, array>, has_more: bool}
     */
    public static function page($params = []): array
    {
        $empty = ['messages' => [], 'has_more' => false];

        $user = Auth::user();
        if (!$user) {
            return $empty;
        }

        $conversationId = $params['conversation_id'] ?? null;
        if (!$conversationId) {
            return $empty;
        }

        $conversation = Conversation::visibleTo($user)->find($conversationId);
        if (!$conversation) {
            return $empty;
        }

        $pinnedMessages = Message::where('conversation_id', $conversation->id)
            ->where('is_pinned', true)
            ->visible()
            ->with(['sender', 'reactions.user:id,fname,lname', 'attachments', 'parent' => GetMessagesQuery::parentInConversation($conversation->id), 'parent.sender'])
            ->orderBy('pinned_at', 'desc')
            ->orderBy('id', 'desc')
            ->limit(self::MAX_PINNED + 1)
            ->get();

        $hasMore = $pinnedMessages->count() > self::MAX_PINNED;
        $pinnedMessages = $pinnedMessages->take(self::MAX_PINNED);

        // Same fields as the main list: whether another member read a message of the viewer's, and each
        // pinned root's replies, read once for the whole list.
        $maxOtherReadId = GetMessagesQuery::maxOtherReadId((int) $conversation->id, (int) $user->id);
        $threadStats = GetMessagesQuery::threadStatsFor($pinnedMessages->pluck('id')->all(), (int) $conversation->id);
        $pageContext = GetMessagesQuery::pageContextFor($pinnedMessages, $user);

        return [
            'messages' => $pinnedMessages->map(function ($msg) use ($user, $conversation, $maxOtherReadId, $threadStats, $pageContext) {
                return GetMessagesQuery::formatMessage($msg, $user, $maxOtherReadId, $threadStats[$msg->id] ?? null, $conversation, $pageContext);
            })->values()->all(),
            'has_more' => $hasMore,
        ];
    }
}
