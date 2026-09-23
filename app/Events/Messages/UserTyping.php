<?php

namespace App\Events\Messages;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Fired when a user is typing in a conversation.
 * Frontend uses this to show/hide the "X is typing..." indicator.
 * No API call needed — payload is the full typing state.
 */
class UserTyping implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public readonly int    $conversationId,
        public readonly int    $senderId,
        public readonly string $senderName,
        public readonly ?int   $threadId = null,
        public readonly bool   $isTyping = true
    ) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("conversation.{$this->conversationId}"),
        ];
    }

    public function broadcastAs(): string
    {
        return 'UserTyping';
    }

    public function broadcastWith(): array
    {
        return [
            'sender_id'   => $this->senderId,
            'sender_name' => $this->senderName,
            'thread_id'   => $this->threadId,
            'is_typing'   => $this->isTyping,
        ];
    }
}
