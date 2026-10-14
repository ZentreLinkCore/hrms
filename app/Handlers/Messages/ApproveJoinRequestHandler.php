<?php

namespace App\Handlers\Messages;

use App\Actions\Messages\RecordSystemEventAction;
use App\Actions\Messages\ResolveJoinRequestAction;
use App\Actions\Messages\UpsertConversationMemberAction;
use App\Handlers\Handler;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ApproveJoinRequestHandler extends Handler
{
    /**
     * A channel admin approves a pending join request: the requester becomes a member.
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
        $requestId = $resolved['join_request']->id;
        $targetAccountId = (int) $resolved['join_request']->account_id;

        // channel_join_requests is unique on (conversation, account, status), so an earlier row with this
        // same outcome for the account (approved, left, asked again) must go before this one can take it.
        // The member row comes first and everything commits together; the event is recorded after.
        $added = DB::transaction(function () use ($conversation, $requestId, $targetAccountId, $user) {
            DB::table('channel_join_requests')
                ->where('conversation_id', $conversation->id)
                ->where('account_id', $targetAccountId)
                ->where('status', 'approved')
                ->where('id', '!=', $requestId)
                ->delete();

            $alreadyMember = DB::table('conversation_members')
                ->where('conversation_id', $conversation->id)
                ->where('account_id', $targetAccountId)
                ->exists();

            if (!$alreadyMember) {
                UpsertConversationMemberAction::insertRow([
                    'conversation_id' => $conversation->id,
                    'account_id'      => $targetAccountId,
                    'is_admin'        => 0,
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]);
            }

            DB::table('channel_join_requests')->where('id', $requestId)->update([
                'status'      => 'approved',
                'reviewed_by' => $user->id,
                'reviewed_at' => now(),
                'updated_at'  => now(),
            ]);

            return !$alreadyMember;
        });

        if ($added) {
            RecordSystemEventAction::execute([
                'conversation_id' => $conversation->id,
                'event_type'      => 'member_joined',
                'actor_id'        => $targetAccountId,
                'target_user_ids' => [$targetAccountId],
            ]);
        }
    }
}
