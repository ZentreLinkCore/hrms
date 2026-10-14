<?php

namespace App\Handlers\Messages;

use App\Actions\Messages\RecordSystemEventAction;
use App\Actions\Messages\UpsertConversationMemberAction;
use App\Handlers\Handler;
use App\Models\Conversation;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class JoinChannelHandler extends Handler
{
    /**
     * The signed-in user joins a channel, or - when the channel requires admin approval and they are
     * not a member yet - asks to join it.
     *
     * @param  array  $params  {conversation_id}
     * @return array{requires_approval: bool, channel_name: string}
     * @throws \Exception 401 unauthenticated, 404 no such channel (or one the user may not see), 403 private channel,
     *                    400 direct message
     */
    public static function execute($params = []): array
    {
        $user = Auth::user();
        if (!$user) {
            throw new \Exception('Unauthenticated', 401);
        }

        $conversation = Conversation::find($params['conversation_id'] ?? 0);
        if (!$conversation) {
            throw new \Exception('Channel not found', 404);
        }

        // Private channels cannot be joined directly
        if ($conversation->type === 'channel' && !empty($conversation->is_private)) {
            throw new \Exception('This is a private channel. You must be added by a channel administrator.', 403);
        }

        // Direct messages cannot be joined
        if ($conversation->type === 'direct' || $conversation->type === 'dm') {
            throw new \Exception('Cannot join a direct message.', 400);
        }

        // A manager-only channel (role = 'manager') is visible only to role_access 1, 2 and 7: anyone else is
        // told it does not exist, so it can be neither joined nor told apart from an unknown id.
        if (!Conversation::isVisibleTo($conversation->id, $user)) {
            throw new \Exception('Channel not found', 404);
        }

        $exists = DB::table('conversation_members')
            ->where('conversation_id', $conversation->id)
            ->where('account_id', $user->id)
            ->exists();

        // If channel requires admin approval and user is not yet a member
        $requiresApproval = (bool) ($conversation->requires_approval ?? false);
        if ($requiresApproval && !$exists) {
            DB::transaction(function () use ($conversation, $user) {
                $existingRequest = DB::table('channel_join_requests')
                    ->where('conversation_id', $conversation->id)
                    ->where('account_id', $user->id)
                    ->where('status', 'pending')
                    ->first();

                if (!$existingRequest) {
                    // channel_join_requests is unique on (conversation, account, status): a second tap (or a
                    // second device) that gets here at the same time loses the race, and the request it
                    // wanted exists already - the same "requested" answer, not an error.
                    try {
                        DB::table('channel_join_requests')->insert([
                            'conversation_id' => $conversation->id,
                            'account_id'      => $user->id,
                            'status'          => 'pending',
                            'created_at'      => now(),
                            'updated_at'      => now(),
                        ]);
                    } catch (QueryException $e) {
                        if (!UpsertConversationMemberAction::isDuplicateKey($e)) {
                            throw $e;
                        }
                    }
                }
            });

            return ['requires_approval' => true, 'channel_name' => (string) $conversation->name];
        }

        if (!$exists) {
            DB::transaction(function () use ($conversation, $user) {
                UpsertConversationMemberAction::insertRow([
                    'conversation_id' => $conversation->id,
                    'account_id'      => $user->id,
                    'is_admin'        => 0,
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]);

                // Clean up any pending join request
                try {
                    DB::table('channel_join_requests')
                        ->where('conversation_id', $conversation->id)
                        ->where('account_id', $user->id)
                        ->delete();
                } catch (\Throwable $e) {
                    Log::warning('[JoinChannelHandler] Could not clear the pending join request: ' . $e->getMessage(), [
                        'conversation_id' => $conversation->id,
                        'account_id'      => $user->id,
                    ]);
                }
            });

            RecordSystemEventAction::execute([
                'conversation_id' => $conversation->id,
                'event_type'      => 'member_joined',
                'actor_id'        => $user->id,
                'target_user_ids' => [$user->id],
            ]);
        }

        return ['requires_approval' => false, 'channel_name' => (string) $conversation->name];
    }
}
