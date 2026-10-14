<?php

namespace App\Actions\Messages;

use App\Actions\Action;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Every member's unread count for one conversation, in ONE grouped query from the stored read
 * position (conversation_members.last_read_message_id): the messages after it that the member did not
 * send. The caller broadcasts or stores the result; this Action never reads the cache, so a cold cache
 * cannot turn a count into "everything".
 */
class CalculateMemberUnreadCountsAction extends Action
{
    /**
     * @param array $params [
     *   'conversation_id'   => int,
     *   'except_account_id' => int|null  optional: leave this member out (the sender),
     *   'account_ids'       => int[]|null optional: only these members,
     * ]
     * @return Collection<int,int> account_id => unread count (0 for a member with nothing unread)
     */
    public static function execute($params = [])
    {
        $conversationId = (int) ($params['conversation_id'] ?? 0);
        $exceptAccountId = isset($params['except_account_id']) ? (int) $params['except_account_id'] : null;
        $accountIds = $params['account_ids'] ?? null;

        $query = DB::table('conversation_members as cm')
            ->leftJoin('messages as um', function ($join) {
                $join->on('um.conversation_id', '=', 'cm.conversation_id')
                    ->whereRaw('um.id > COALESCE(cm.last_read_message_id, 0)')
                    ->whereRaw('um.sender_id != cm.account_id');
            })
            ->where('cm.conversation_id', $conversationId);

        if ($exceptAccountId !== null) {
            $query->where('cm.account_id', '!=', $exceptAccountId);
        }
        if (is_array($accountIds)) {
            $query->whereIn('cm.account_id', array_map('intval', $accountIds));
        }

        return $query
            ->groupBy('cm.account_id')
            ->selectRaw('cm.account_id as account_id, COUNT(um.id) as unread')
            ->pluck('unread', 'account_id')
            ->map(fn ($count) => (int) $count);
    }
}
