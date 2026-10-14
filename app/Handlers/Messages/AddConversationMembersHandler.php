<?php

namespace App\Handlers\Messages;

use App\Actions\Messages\IsChannelAdminAction;
use App\Actions\Messages\RecordSystemEventAction;
use App\Actions\Messages\UpsertConversationMemberAction;
use App\Handlers\Handler;
use App\Models\Conversation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AddConversationMembersHandler extends Handler
{
    /**
     * A channel admin (the creator or a co-admin) adds people to a channel.
     *
     * @param  array  $params  {conversation_id, member_ids}
     * @return void
     * @throws \Exception 401 unauthenticated, 404 conversation not found, 403 not a channel or not a channel admin,
     *                    400 no members given
     */
    public static function execute($params = []): void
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

        $memberIds = $params['member_ids'] ?? [];
        if (empty($memberIds)) {
            throw new \Exception('No members selected', 400);
        }

        // Verify caller has admin permission (creator or co-admin ONLY, never role_access)
        if (!IsChannelAdminAction::execute(['conversation' => $conversation, 'account_id' => (int) $user->id])) {
            throw new \Exception('Permission denied. Only channel creator or co-admins can add members.', 403);
        }

        $actuallyAddedIds = DB::transaction(function () use ($conversation, $memberIds) {
            $added = [];

            foreach ((array) $memberIds as $mId) {
                $exists = DB::table('conversation_members')
                    ->where('conversation_id', $conversation->id)
                    ->where('account_id', (int) $mId)
                    ->exists();

                if (!$exists) {
                    UpsertConversationMemberAction::insertRow([
                        'conversation_id' => $conversation->id,
                        'account_id'      => (int) $mId,
                        'is_admin'        => 0, // Newly added members are normal members
                        'created_at'      => now(),
                        'updated_at'      => now(),
                    ]);
                    $added[] = (int) $mId;
                }
            }

            return $added;
        });

        // Record member_joined (self-join) or member_added (by actor) system event, once the rows are committed
        if (!empty($actuallyAddedIds)) {
            $isSelfJoin = (count($actuallyAddedIds) === 1 && (int) $actuallyAddedIds[0] === (int) $user->id);
            RecordSystemEventAction::execute([
                'conversation_id' => $conversation->id,
                'event_type'      => $isSelfJoin ? 'member_joined' : 'member_added',
                'actor_id'        => $user->id,
                'target_user_ids' => $actuallyAddedIds,
            ]);
        }
    }
}
