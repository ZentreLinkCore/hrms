<?php

namespace App\Events\Messages;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Fired on the per-user private channel when a NEW message arrives
 * in any conversation the user is part of.
 *
 * This lets the navbar badge update in real-time without any polling.
 * Also updates the conversation sidebar's last message preview.
 *
 * Broadcast target: private-user.{userId} (one channel per user)
 */
class UnreadCountUpdated implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly int    $userId,          // The recipient user to notify
        public readonly int    $conversationId,
        public readonly int    $unreadCount,     // Total unread across all conversations
        public readonly string $lastMessage,     // Preview text for sidebar
        public readonly string $lastMessageTime,
        public readonly bool   $lastMessageSent, // true if the current user sent it
        public readonly bool   $isThreadReply = false,
        public readonly bool   $isReadEcho = false // the reader's own read, sent to their devices: not a new message
    ) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("user.{$this->userId}"),
        ];
    }

    public function broadcastAs(): string
    {
        return 'UnreadCountUpdated';
    }

    public function broadcastWith(): array
    {
        return [
            'conversation_id'        => $this->conversationId,
            'unread_count'           => $this->unreadCount,
            'last_message'           => $this->lastMessage,
            'last_message_time'      => $this->lastMessageTime,
            'last_message_sent'      => $this->lastMessageSent,
            'is_thread_reply'        => $this->isThreadReply,
            'last_message_is_thread' => $this->isThreadReply,
            'read_echo'              => $this->isReadEcho,
        ];
    }
}
