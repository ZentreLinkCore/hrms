<?php

namespace App\Events\Messages;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Fired when a user pins or unpins a message in a conversation.
 * Broadcasts the updated pin status to all members in real-time.
 *
 * The payload is the same for every subscriber, so it carries flags only: a message formatted for the
 * pinner ("You", isSent, canDecide) would be wrong for everyone else. A client that needs the message
 * itself refetches GET /pinned.
 */
class MessagePinUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly int     $conversationId,
        public readonly int     $messageId,
        public readonly bool    $isPinned,
        public readonly ?string $pinnedAt = null,
        /** @var array{id: int, name: string}|null who pinned it; null when the message is unpinned */
        public readonly ?array  $pinnedBy = null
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
     * JS client listens for '.MessagePinUpdated' on the channel.
     */
    public function broadcastAs(): string
    {
        return 'MessagePinUpdated';
    }

    /**
     * Data sent to WebSocket clients.
     */
    public function broadcastWith(): array
    {
        return [
            'conversation_id' => $this->conversationId,
            'message_id'      => $this->messageId,
            'is_pinned'       => $this->isPinned,
            'pinned_at'       => $this->pinnedAt,
            'pinned_by'       => $this->pinnedBy,
        ];
    }
}
