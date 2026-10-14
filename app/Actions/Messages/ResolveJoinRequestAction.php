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

    /**
     * Records a reviewer's decision on a request, but only while it is still pending: the update is
     * `... where status = 'pending'`, so two admins resolving at once, or the same one twice, cannot flip an
     * already decided request. Call it inside the caller's transaction: the exception rolls its writes back.
     *
     * @param  string  $status  'approved' | 'declined'
     * @throws \Exception 409 the request is no longer pending
     */
    public static function settle(int $requestId, string $status, int $reviewerId): void
    {
        $changed = DB::table('channel_join_requests')
            ->where('id', $requestId)
            ->where('status', 'pending')
            ->update([
                'status'      => $status,
                'reviewed_by' => $reviewerId,
                'reviewed_at' => now(),
                'updated_at'  => now(),
            ]);

        if ($changed === 0) {
            throw new \Exception('This join request has already been resolved.', 409);
        }
    }
}
