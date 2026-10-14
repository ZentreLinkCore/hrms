<?php

namespace App\Handlers\Messages;

use App\Handlers\Handler;
use App\Models\Conversation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DropConversationHandler extends Handler
{
    /**
     * Drops a channel with everything that belongs to it: its messages, their reactions and attachments, the
     * section placements, join requests and custom mentions of the channel, and its members. The channel's
     * admins and administrators (role_access 1) may do it; default company channels and direct messages never.
     *
     * The rows go in one transaction; the uploaded files are deleted only after it commits, by the same rules a
     * deleted message follows.
     *
     * @param  array  $params  {conversation_id}
     * @return array{channel_name: string, dropped_id: int}
     * @throws \Exception 401 unauthenticated, 404 no such conversation, 403 not a channel / not an admin, 400 default channel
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

        // Default channels cannot be dropped: the is_system flag (the migration back-fill flags the legacy
        // default channels), never an id or a name.
        $isDefaultChannel = (bool)$conversation->is_system;

        if ($isDefaultChannel) {
            throw new \Exception('Default company channels cannot be dropped.', 400);
        }

        // Lead Admin (creator) or channel admin can drop the channel
        $isLeadAdmin = (isset($conversation->created_by) && (int)$conversation->created_by === (int)$user->id);
        if (!$isLeadAdmin) {
            $userPivot = DB::table('conversation_members')
                ->where('conversation_id', $conversation->id)
                ->where('account_id', $user->id)
                ->first();
            if ($userPivot && !empty($userPivot->is_admin)) {
                $isLeadAdmin = true;
            }
        }

        if (!$isLeadAdmin && (int)$user->role_access !== 1) {
            throw new \Exception('Permission denied. Only a channel admin can drop this channel.', 403);
        }

        $channelName = $conversation->name;
        $convId = (int)$conversation->id;

        // Delete all associated messages, reactions, attachments, memberships, dependants, and conversation record from DB
        $attachmentPaths = [];

        DB::transaction(function () use ($convId, $conversation, &$attachmentPaths) {
            // Messages go in chunks, so a long channel is never held in memory as one id list. The stored
            // files are only noted here: they are deleted once the rows are gone for good (below).
            DB::table('messages')->where('conversation_id', $convId)->chunkById(500, function ($messages) use (&$attachmentPaths) {
                $messageIds = $messages->pluck('id')->all();

                // 1. Delete message reactions
                DB::table('message_reactions')->whereIn('message_id', $messageIds)->delete();

                // 2. Delete message attachments
                foreach (DB::table('message_attachments')->whereIn('message_id', $messageIds)->pluck('path') as $path) {
                    $attachmentPaths[] = $path;
                }
                DB::table('message_attachments')->whereIn('message_id', $messageIds)->delete();

                // 3. Delete messages
                DB::table('messages')->whereIn('id', $messageIds)->delete();
            });

            // 4. Delete what hangs off the channel itself: these tables have no foreign keys to cascade
            DB::table('channel_section_items')->where('conversation_id', $convId)->delete();
            DB::table('channel_join_requests')->where('conversation_id', $convId)->delete();
            DB::table('custom_mentions')->where('conversation_id', $convId)->delete();

            // 5. Delete conversation members
            DB::table('conversation_members')->where('conversation_id', $convId)->delete();

            // 6. Delete conversation record from DB
            $conversation->delete();
        });

        // The rows are committed: now the uploaded files, by the same rules a deleted message follows.
        foreach (array_unique($attachmentPaths) as $path) {
            DeleteMessageHandler::deleteAttachmentFile($path);
        }

        return ['channel_name' => $channelName, 'dropped_id' => $convId];
    }
}
