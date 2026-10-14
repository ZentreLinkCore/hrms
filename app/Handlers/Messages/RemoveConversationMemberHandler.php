<?php

namespace App\Handlers\Messages;

use App\Actions\Messages\IsChannelAdminAction;
use App\Actions\Messages\RecordSystemEventAction;
use App\Handlers\Handler;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RemoveConversationMemberHandler extends Handler
{
    /**
     * Removes a member from a channel, or lets a member leave it. Only the creator or a co-admin removes
     * someone else. When the Lead Admin leaves, the first other admin takes over as Lead Admin.
     *
     * @param  array  $params  {conversation_id, member_id}
     * @return array{removed_member_id: int, is_self: bool}
     * @throws \Exception 401 unauthenticated, 404 conversation or member not found, 403 not allowed,
     *                    400 the Lead Admin cannot leave without a co-admin to take over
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

        // AC-36: Member management is disabled for system channels.
        if ($conversation->is_system) {
            throw new \Exception('Member management is disabled for system channels.', 403);
        }

        $currentUserMember = DB::table('conversation_members')
            ->where('conversation_id', $conversation->id)
            ->where('account_id', $user->id)
            ->first();

        if (!$currentUserMember) {
            throw new \Exception('Unauthorized access to conversation', 403);
        }

        $isCurrentUserAdmin = IsChannelAdminAction::execute([
            'conversation' => $conversation,
            'account_id'   => (int) $user->id,
            'member'       => $currentUserMember,
        ]);

        $targetMemberId = (int) ($params['member_id'] ?? 0);
        $isSelf = ((int) $user->id === $targetMemberId);

        // Permission rule:
        // Only channel creator or co-admins can remove other members (never role_access)!
        if (!$isSelf && !$isCurrentUserAdmin) {
            throw new \Exception('Permission denied. Only channel creator or co-admins can remove members.', 403);
        }

        $targetMember = DB::table('conversation_members')
            ->where('conversation_id', $conversation->id)
            ->where('account_id', $targetMemberId)
            ->first();

        if (!$targetMember) {
            throw new \Exception('Member not found in this group', 404);
        }

        // Lead Admin Leave Guard:
        // If the user leaving is the Lead Admin (created_by), they cannot leave unless there is at least one other admin.
        // When leaving, the 1st admin automatically succeeds as the new Lead Admin!
        $newLeadAdminId = null;
        if ($isSelf && isset($conversation->created_by) && (int) $conversation->created_by === (int) $user->id) {
            $otherAdmin = DB::table('conversation_members')
                ->where('conversation_id', $conversation->id)
                ->where('account_id', '!=', $user->id)
                ->where('is_admin', 1)
                ->orderBy('id', 'asc')
                ->first();

            if (!$otherAdmin) {
                throw new \Exception('As the Lead Admin, you cannot leave this channel without setting at least one Co-Admin to take over leadership. Please assign a Co-Admin first, or drop/archive the channel.', 400);
            }

            $newLeadAdminId = (int) $otherAdmin->account_id;
        }

        DB::transaction(function () use ($conversation, $user, $targetMemberId, $newLeadAdminId) {
            if ($newLeadAdminId !== null) {
                // 1st admin becomes the new Lead Admin!
                $conversation->created_by = $newLeadAdminId;
                $conversation->save();

                try {
                    $newLeadUser = DB::table('accounts')->where('id', $newLeadAdminId)->first();
                    $newLeadName = $newLeadUser ? trim($newLeadUser->fname . ' ' . $newLeadUser->lname) : 'A co-admin';
                    $oldLeadName = trim($user->fname . ' ' . $user->lname);
                    Message::create([
                        'conversation_id' => $conversation->id,
                        'sender_id'       => $user->id,
                        'text'            => "👑 {$oldLeadName} left the channel. {$newLeadName} is now the Lead Admin.",
                        'created_at'      => now(),
                    ]);
                } catch (\Throwable $e) {
                    Log::warning('[RemoveConversationMemberHandler] Could not post the Lead Admin handover message: ' . $e->getMessage(), [
                        'conversation_id' => $conversation->id,
                        'new_lead_admin'  => $newLeadAdminId,
                    ]);
                }
            }

            DB::table('conversation_members')
                ->where('conversation_id', $conversation->id)
                ->where('account_id', $targetMemberId)
                ->delete();
        });

        // Record member_left (self) or member_removed (by actor) system event, once the removal is committed
        RecordSystemEventAction::execute([
            'conversation_id' => $conversation->id,
            'event_type'      => $isSelf ? 'member_left' : 'member_removed',
            'actor_id'        => $user->id,
            'target_user_ids' => [$targetMemberId],
        ]);

        return ['removed_member_id' => $targetMemberId, 'is_self' => $isSelf];
    }
}
