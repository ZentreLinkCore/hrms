<?php

namespace App\Handlers\Messages;

use App\Actions\Messages\ResolveJoinRequestAction;
use App\Handlers\Handler;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DeclineJoinRequestHandler extends Handler
{
    /**
     * A channel admin declines a pending join request.
     *
     * @param  array  $params  {conversation_id, request_id}
     * @return void
     * @throws \Exception 401 unauthenticated, 404 conversation or request not found, 403 not a channel admin
     */
    public static function execute($params = []): void
    {
        $user = Auth::user();
        if (!$user) {
            throw new \Exception('Unauthenticated', 401);
        }

        $resolved = ResolveJoinRequestAction::execute([
            'conversation_id' => $params['conversation_id'] ?? 0,
            'request_id'      => $params['request_id'] ?? 0,
            'account_id'      => (int) $user->id,
        ]);
        $conversation = $resolved['conversation'];
        $joinReq = $resolved['join_request'];

        // Unique on (conversation, account, status): an earlier decline of the same account must not block this one.
        DB::transaction(function () use ($conversation, $joinReq, $user) {
            DB::table('channel_join_requests')
                ->where('conversation_id', $conversation->id)
                ->where('account_id', $joinReq->account_id)
                ->where('status', 'declined')
                ->where('id', '!=', $joinReq->id)
                ->delete();

            DB::table('channel_join_requests')->where('id', $joinReq->id)->update([
                'status'      => 'declined',
                'reviewed_by' => $user->id,
                'reviewed_at' => now(),
                'updated_at'  => now(),
            ]);
        });
    }
}
