<?php

namespace App\Handlers\Messages;

use App\Actions\Messages\IsChannelAdminAction;
use App\Actions\Messages\RecordSystemEventAction;
use App\Handlers\Handler;
use App\Models\Conversation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UpdateMemberRoleHandler extends Handler
{
    /**
     * A channel admin promotes a member to Co-Admin, or reverts a Co-Admin to Member. The channel creator
     * (Lead Admin) keeps the role for good.
     *
     * @param  array  $params  {conversation_id, member_id, is_admin}
     * @return array{conversation_id: int, member_id: int, is_admin: bool}
     * @throws \Exception 401 unauthenticated, 404 conversation or member not found, 403 not a channel or not a
     *                    channel admin, 400 the target is the channel creator
     */
    public static function execute($params = []): array
    {
        $user = Auth::user();
        if (!$user) {
            throw new \Exception('Unauthenticated', 401);
        }

        $conversation = Conversation::find($params['conversation_id'] ?? 0);
        if (!$conversation) {
            throw new \Exception('Conversation not found', 404);
        }

        // Members, roles and dropping are channel features: a direct message belongs to its two people,
        // and one of them must not be able to add a third person to it or delete it for both.
        if ($conversation->type !== 'channel') {
            throw new \Exception('This is only available for channels.', 403);
        }

        // Verify caller has admin permission
        if (!IsChannelAdminAction::execute(['conversation' => $conversation, 'account_id' => (int) $user->id])) {
            throw new \Exception('Permission denied. Only channel admins can assign co-admins.', 403);
        }

        $targetMemberId = (int) ($params['member_id'] ?? 0);

        // Cannot modify creator's role
        if (isset($conversation->created_by) && (int) $conversation->created_by === $targetMemberId) {
            throw new \Exception('The channel creator is the lead admin and their role cannot be changed.', 400);
        }

        $targetMember = DB::table('conversation_members')
            ->where('conversation_id', $conversation->id)
            ->where('account_id', $targetMemberId)
            ->first();

        if (!$targetMember) {
            throw new \Exception('Member not found in this channel', 404);
        }

        $isAdmin = (bool) ($params['is_admin'] ?? false);

        DB::transaction(function () use ($conversation, $targetMemberId, $isAdmin) {
            DB::table('conversation_members')
                ->where('conversation_id', $conversation->id)
                ->where('account_id', $targetMemberId)
                ->update([
                    'is_admin'   => $isAdmin ? 1 : 0,
                    'updated_at' => now(),
                ]);
        });

        // Record member_promoted or member_demoted system event
        RecordSystemEventAction::execute([
            'conversation_id' => $conversation->id,
            'event_type'      => $isAdmin ? 'member_promoted' : 'member_demoted',
            'actor_id'        => $user->id,
            'target_user_ids' => [$targetMemberId],
        ]);

        return ['conversation_id' => (int) $conversation->id, 'member_id' => $targetMemberId, 'is_admin' => $isAdmin];
    }
}
