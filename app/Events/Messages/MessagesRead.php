<?php

namespace App\Events\Messages;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Fired when a user's read position advances - in a conversation, or in one thread
 * (thread_root_id set; threads keep their own read positions). Broadcasts to the
 * conversation channel so the other members move that user's seen avatar.
 */
class MessagesRead implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly int $conversationId,
        public readonly int $readerId,
        public readonly string $readerName,
        public readonly ?string $readerAvatar,
        public readonly int $lastReadId,
        public readonly ?string $seenAt = null,
        public readonly ?string $seenTime = null,
        public readonly ?int $threadRootId = null
    ) {}

    /**
     * Broadcast on the private conversation channel.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("conversation.{$this->conversationId}"),
        ];
    }

    /**
     * Event name for Pusher / Echo clients.
     */
    public function broadcastAs(): string
    {
        return 'MessagesRead';
    }

    /**
     * Data payload for frontend clients.
     */
    public function broadcastWith(): array
    {
        return [
            'conversation_id' => $this->conversationId,
            'reader_id'       => $this->readerId,
            'reader_name'     => $this->readerName,
            'reader_avatar'   => $this->readerAvatar,
            'last_read_id'    => $this->lastReadId,
            'seen_at'         => $this->seenAt ?? now()->toIso8601String(),
            'seen_time'       => $this->seenTime ?? now()->format('g:i A'),
            'thread_root_id'  => $this->threadRootId,
        ];
    }
}
