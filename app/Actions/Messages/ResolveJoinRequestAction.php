<?php

namespace App\Actions\Messages;

use App\Actions\Action;
use App\Models\Conversation;
use Illuminate\Support\Facades\DB;

/**
 * Loads a channel's join request for a reviewer, after checking the reviewer may decide it
 * (the channel creator or a co-admin). The shared first half of approving and declining.
 */
class ResolveJoinRequestAction extends Action
{
    /**
     * @param array $params [
     *   'conversation_id' => int,
     *   'request_id'      => int,
     *   'account_id'      => int  the reviewer,
     * ]
     * @return array{conversation: Conversation, join_request: object}
     * @throws \Exception 404 conversation or request not found, 403 reviewer is not a channel admin
     */
    public static function execute($params = [])
    {
        $conversation = Conversation::find($params['conversation_id'] ?? 0);
        if (!$conversation) {
            throw new \Exception('Conversation not found', 404);
        }

        if (!IsChannelAdminAction::execute(['conversation' => $conversation, 'account_id' => $params['account_id'] ?? 0])) {
            throw new \Exception('Permission denied.', 403);
        }

        $joinRequest = DB::table('channel_join_requests')
            ->where('id', $params['request_id'] ?? 0)
            ->where('conversation_id', $conversation->id)
            ->first();
        if (!$joinRequest) {
            throw new \Exception('Join request not found.', 404);
        }

        return ['conversation' => $conversation, 'join_request' => $joinRequest];
    }
}
