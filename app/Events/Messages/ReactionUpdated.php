<?php

namespace App\Events\Messages;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Fired when a user toggles a reaction on a message.
 * Broadcasts the full recalculated reaction array (with reactors) to all
 * members of the conversation — frontend replaces the message's reactions in-place.
 */
class ReactionUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly int   $conversationId,
        public readonly int   $messageId,
        public readonly array $reactions,  // pre-formatted reactions with reactors
        public readonly int   $version     // monotonic per-message counter — see ToggleReactionHandler
    ) {}

    /**
     * Broadcast on the same private conversation channel as MessageSent.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("conversation.{$this->conversationId}"),
        ];
    }

    /**
     * JS client listens for '.ReactionUpdated' on the channel.
     */
    public function broadcastAs(): string
    {
        return 'ReactionUpdated';
    }

    /**
     * Only send what the frontend needs — message_id + refreshed reactions array.
     */
    public function broadcastWith(): array
    {
        return [
            'message_id'      => $this->messageId,
            'conversation_id' => $this->conversationId,
            'reactions'       => $this->reactions,
            'version'         => $this->version,
        ];
    }
}
