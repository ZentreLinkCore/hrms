<?php

namespace App\Handlers\Messages;

use App\Handlers\Handler;
use App\Models\Message;
use App\Events\Messages\UnreadCountUpdated;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DeleteMessageHandler extends Handler
{
    /**
     * Mark a message as deleted, leaving a trace.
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

        // Replace text with deleted trace
        $message->text = 'This message was deleted.';
        $message->is_deleted = true;
        $message->linked_ticket_id = null;
        $message->linked_ticket_type = null;
        $message->linked_ticket_title = null;
        $message->linked_ticket_status = null;
        $message->linked_ticket_status_color = null;
        $message->save();

        // Delete physical attachment files (images, videos, documents) from disk/storage
        $attachments = $message->attachments()->get();
        foreach ($attachments as $attachment) {
            if (!empty($attachment->path)) {
                $rawPath = $attachment->path;
                // Normalize path to get disk-relative path (e.g. "storage/messages/uuid.ext" -> "messages/uuid.ext")
                $diskPath = preg_replace('/^\/?storage\//', '', $rawPath);

                // 1. Delete via Laravel Storage facade on 'public' disk
                try {
                    if (Storage::disk('public')->exists($diskPath)) {
                        Storage::disk('public')->delete($diskPath);
                    }
                } catch (\Throwable $e) {
                    // Safe error suppression
                }

                // 2. Direct fallback unlink for storage_path and public_path
                try {
                    $storageFilePath = storage_path('app/public/' . $diskPath);
                    if (file_exists($storageFilePath) && is_file($storageFilePath)) {
                        @unlink($storageFilePath);
                    }
                    $publicFilePath = public_path($rawPath);
                    if (file_exists($publicFilePath) && is_file($publicFilePath)) {
                        @unlink($publicFilePath);
                    }
                } catch (\Throwable $e) {
                    // Safe error suppression
                }
            }
        }

        // Clear associated reactions and attachments
        $message->reactions()->delete();
        $message->attachments()->delete();

        // Broadcast last message preview update if this was the latest message
        $latest = Message::where('conversation_id', $conversationId)
            ->orderBy('id', 'desc')
            ->first();

        if ($latest && $latest->id === $message->id) {
            $timeStr = $message->created_at ? $message->created_at->format('h:i A') : '';
            broadcast(new UnreadCountUpdated(
                userId: $user->id,
                conversationId: $conversationId,
                unreadCount: 0,
                lastMessage: 'This message was deleted.',
                lastMessageTime: $timeStr,
                lastMessageSent: true
            ));
        }

        return [
            'id'        => $message->id,
            'text'      => 'This message was deleted.',
            'isDeleted' => true,
        ];
    }
}
