<?php

namespace App\Handlers\Messages;

use App\Handlers\Handler;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\MessageAttachment;
use App\Models\MessageReaction;
use App\Events\Messages\UnreadCountUpdated;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class DeleteMessageHandler extends Handler
{
    /**
     * Permanently delete a message and its related data.
     * If the message is a thread root, cascades to all replies/sub-replies and associated data.
     * If the message is a thread reply, deletes only that specific reply.
     *
     * @param  array  $params  {conversation_id, message_id}
     * @return array
     * @throws \Exception
     */
    public static function execute($params = []): array
    {
        $user           = Auth::user();
        $conversationId = (int) ($params['conversation_id'] ?? 0);
        $messageId      = (int) ($params['message_id'] ?? 0);

        if (!$user) {
            throw new \Exception('Unauthenticated', 401);
        }

        if (!$conversationId || !$messageId) {
            throw new \Exception('conversation_id and message_id are required', 400);
        }

        $message = Message::where('id', $messageId)
            ->where('conversation_id', $conversationId)
            ->first();

        if (!$message) {
            throw new \Exception('Message not found', 404);
        }

        if ((int)$message->sender_id !== (int)$user->id) {
            throw new \Exception('You can only delete your own messages', 403);
        }

        return DB::transaction(function () use ($user, $conversationId, $messageId, $message) {
            $isRoot = empty($message->reply_to_id);
            $deletedIds = [$message->id];

            if ($isRoot) {
                // ── 1. Thread Root Message Delete: collect the entire thread tree ──
                $currentParentIds = [$message->id];

                while (!empty($currentParentIds)) {
                    $childReplies = Message::where('conversation_id', $conversationId)
                        ->whereIn('reply_to_id', $currentParentIds)
                        ->whereNotIn('id', $deletedIds)
                        ->with(['attachments'])
                        ->get();

                    if ($childReplies->isEmpty()) {
                        break;
                    }

                    foreach ($childReplies as $child) {
                        $deletedIds[] = $child->id;
                    }
                    $currentParentIds = $childReplies->pluck('id')->all();
                }

                // Delete physical storage files for all attachments across root and all replies
                $attachments = MessageAttachment::whereIn('message_id', $deletedIds)->get();
                foreach ($attachments as $att) {
                    self::deleteAttachmentFile($att->path, $deletedIds);
                }

                // Cascade delete all message attachments and reactions
                MessageAttachment::whereIn('message_id', $deletedIds)->delete();
                MessageReaction::whereIn('message_id', $deletedIds)->delete();

                // Delete replies first to prevent MySQL foreign key constraints from touching them
                $childIds = array_values(array_diff($deletedIds, [$message->id]));
                if (!empty($childIds)) {
                    Message::whereIn('id', $childIds)->delete();
                }

                // Finally delete the root message
                $message->delete();
            } else {
                // ── 2. Thread Reply Delete: delete ONLY this specific reply ──
                // If any sub-replies pointed directly to this reply, re-parent them to this reply's parent/root
                Message::where('conversation_id', $conversationId)
                    ->where('reply_to_id', $message->id)
                    ->update(['reply_to_id' => $message->reply_to_id]);

                // Delete physical storage files for this reply's attachments
                $attachments = $message->attachments()->get();
                foreach ($attachments as $att) {
                    self::deleteAttachmentFile($att->path, [$message->id]);
                }

                // Delete attachments and reactions
                $message->attachments()->delete();
                $message->reactions()->delete();

                // Permanently delete the reply message
                $message->delete();
            }

            // ── 3. Find the NEW latest message for conversation preview ──
            $latest = Message::where('conversation_id', $conversationId)
                ->where(function ($threadQuery) {
                    $threadQuery->whereNull('reply_to_id');
                    if (\Illuminate\Support\Facades\Schema::hasColumn('messages', 'is_thread_broadcast')) {
                        $threadQuery->orWhere('is_thread_broadcast', true);
                    }
                })
                ->where(function ($delQuery) {
                    if (\Illuminate\Support\Facades\Schema::hasColumn('messages', 'is_deleted')) {
                        $delQuery->where('is_deleted', false);
                    }
                    $delQuery->where('text', '!=', 'This message was deleted.')
                        ->where('text', '!=', 'You deleted this message');
                })
                ->with(['attachments'])
                ->orderBy('id', 'desc')
                ->first();

            $previewText = 'No messages yet';
            $timeStr = '';
            $isSentForUser = false;

            if ($latest) {
                $previewText = 'Sent a message';
                if (!empty(trim($latest->text ?? ''))) {
                    $previewText = mb_substr($latest->text, 0, 80);
                } elseif (!empty($latest->linked_ticket_title)) {
                    $previewText = 'Ticket: ' . $latest->linked_ticket_title;
                } elseif ($latest->attachments && $latest->attachments->isNotEmpty()) {
                    $firstAtt = $latest->attachments->first();
                    $attType = strtolower($firstAtt->type ?? '');
                    if (str_contains($attType, 'image') || in_array($attType, ['image', 'photo', 'gif'])) {
                        $previewText = 'Sent a photo';
                    } elseif (str_contains($attType, 'video') || in_array($attType, ['video'])) {
                        $previewText = 'Sent a video';
                    } elseif (str_contains($attType, 'audio') || in_array($attType, ['audio', 'voice'])) {
                        $previewText = 'Sent a voice message';
                    } else {
                        $previewText = 'Sent a file';
                    }
                }
                $timeStr = $latest->created_at ? $latest->created_at->format('h:i A') : '';
                $isSentForUser = ((int)$latest->sender_id === (int)$user->id);
            }

            $isThreadReply = ($latest && !empty($latest->reply_to_id));

            // ── 4. Broadcast UnreadCountUpdated to sender and conversation members ──
            $conversation = Conversation::with('members')->find($conversationId);
            if ($conversation) {
                // Sender broadcast
                try {
                    broadcast(new UnreadCountUpdated(
                        userId: $user->id,
                        conversationId: $conversationId,
                        unreadCount: 0,
                        lastMessage: $previewText,
                        lastMessageTime: $timeStr,
                        lastMessageSent: $isSentForUser,
                        isThreadReply: $isThreadReply
                    ));
                } catch (\Throwable $e) {
                    Log::warning('[DeleteMessageHandler] Sender UnreadCountUpdated broadcast failed: ' . $e->getMessage());
                }

                // Other members broadcast
                $otherMembers = $conversation->members->filter(fn($m) => (int)$m->id !== (int)$user->id);
                foreach ($otherMembers as $member) {
                    $lastReadId = (int) Cache::get("last_read_{$conversationId}_{$member->id}", 0);
                    $unreadForMember = Message::where('conversation_id', $conversationId)
                        ->where(function ($delQuery) {
                            if (\Illuminate\Support\Facades\Schema::hasColumn('messages', 'is_deleted')) {
                                $delQuery->where('is_deleted', false);
                            }
                            $delQuery->where('text', '!=', 'This message was deleted.')
                                ->where('text', '!=', 'You deleted this message');
                        })
                        ->where('id', '>', $lastReadId)
                        ->where('sender_id', '!=', $member->id)
                        ->count();

                    try {
                        broadcast(new UnreadCountUpdated(
                            userId: $member->id,
                            conversationId: $conversationId,
                            unreadCount: $unreadForMember,
                            lastMessage: $previewText,
                            lastMessageTime: $timeStr,
                            lastMessageSent: ($latest && (int)$latest->sender_id === (int)$member->id),
                            isThreadReply: $isThreadReply
                        ));
                    } catch (\Throwable $e) {
                        Log::warning('[DeleteMessageHandler] Recipient UnreadCountUpdated broadcast failed: ' . $e->getMessage());
                    }
                }
            }

            return [
                'id'                 => $messageId,
                'isDeleted'          => true,
                'isThreadRoot'       => $isRoot,
                'deletedMessageIds'  => $deletedIds,
                'newLatestMessage'   => $latest ? [
                    'id'      => $latest->id,
                    'text'    => $previewText,
                    'time'    => $timeStr,
                    'isSent'  => $isSentForUser,
                ] : null,
            ];
        });
    }

    /**
     * Delete an attachment's file from the public disk, and only from there. The path is client-supplied
     * data, so it can never climb out of the disk root, only issued upload paths are touched, and a file
     * that another message still references is left alone.
     *
     * @param  array<int>  $deletingMessageIds  messages being deleted in this call
     */
    private static function deleteAttachmentFile(?string $rawPath, array $deletingMessageIds = []): void
    {
        if (empty($rawPath)) {
            return;
        }

        $diskPath = preg_replace('/^\/?storage\//', '', $rawPath);

        if (
            str_contains($diskPath, '..')
            || str_contains($diskPath, "\0")
            || str_contains($diskPath, '\\')
            || !str_starts_with($diskPath, 'messages/')
        ) {
            return;
        }

        $stillUsed = MessageAttachment::where('path', $rawPath)
            ->whereNotIn('message_id', $deletingMessageIds)
            ->exists();
        if ($stillUsed) {
            return;
        }

        try {
            Storage::disk('public')->delete($diskPath);
        } catch (\Throwable $e) {
            Log::warning('[DeleteMessageHandler] Could not delete attachment file: ' . $e->getMessage());
        }
    }
}
