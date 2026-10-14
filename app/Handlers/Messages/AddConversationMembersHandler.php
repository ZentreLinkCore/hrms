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
    /** The most people one request may add, as createConversation caps its lists. */
    private const MAX_MEMBERS_PER_REQUEST = 500;

    /**
     * A channel admin (the creator or a co-admin) adds people to a channel.
     *
     * @param  array  $params  {conversation_id, member_ids}
     * @return void
     * @throws \Exception 401 unauthenticated, 404 conversation not found, 403 not a channel or not a channel admin,
     *                    400 no members given, 422 member_ids is not a list of existing accounts (or too long)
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

        $memberIds = self::validatedMemberIds($memberIds);

        $actuallyAddedIds = DB::transaction(function () use ($conversation, $memberIds) {
            $added = [];

            foreach ($memberIds as $mId) {
                $exists = DB::table('conversation_members')
                    ->where('conversation_id', $conversation->id)
                    ->where('account_id', $mId)
                    ->exists();

                if (!$exists) {
                    UpsertConversationMemberAction::insertRow([
                        'conversation_id' => $conversation->id,
                        'account_id'      => $mId,
                        'is_admin'        => 0, // Newly added members are normal members
                        'created_at'      => now(),
                        'updated_at'      => now(),
                    ]);
                    $added[] = $mId;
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

    /**
     * member_ids must be a list of positive whole numbers naming real accounts: the schema has no foreign
     * keys, so nothing else stops a junk id from becoming a "Member #0" row. Nothing is written before this.
     *
     * @param  mixed  $memberIds
     * @return int[] the ids, each once
     * @throws \Exception 422
     */
    private static function validatedMemberIds($memberIds): array
    {
        if (!is_array($memberIds)) {
            throw new \Exception('member_ids must be a list of account ids.', 422);
        }
        if (count($memberIds) > self::MAX_MEMBERS_PER_REQUEST) {
            throw new \Exception('You can add at most ' . self::MAX_MEMBERS_PER_REQUEST . ' people at once.', 422);
        }

        $ids = [];
        foreach ($memberIds as $id) {
            $isWholeNumber = is_int($id) || (is_string($id) && ctype_digit($id));
            if (!$isWholeNumber || (int) $id < 1) {
                throw new \Exception('member_ids must be a list of account ids.', 422);
            }
            $ids[(int) $id] = (int) $id;
        }
        $ids = array_values($ids);

        $known = DB::table('accounts')->whereIn('id', $ids)->count();
        if ($known !== count($ids)) {
            throw new \Exception('Some of the selected people do not exist.', 422);
        }

        return $ids;
    }
}
