<?php

namespace App\Events\Messages;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Fired when a new message is sent in a conversation.
 * Broadcasts the full formatted message object to all members
 * of the conversation channel — frontend pushes it directly to chat list.
 */
class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly int   $conversationId,
        public readonly array $message  // pre-formatted, same shape as API response
    ) {}

    /**
     * Broadcast on the private conversation channel.
     * Channel authorization is in routes/channels.php.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("conversation.{$this->conversationId}"),
        ];
    }

    /**
     * Customize the event name the JS client listens for.
     */
    public function broadcastAs(): string
    {
        return 'MessageSent';
    }

    /**
     * Data sent to the frontend. Only include what the UI needs.
     */
    public function broadcastWith(): array
    {
        return [
            'message'         => $this->message,
            'conversation_id' => $this->conversationId,
        ];
    }
}
