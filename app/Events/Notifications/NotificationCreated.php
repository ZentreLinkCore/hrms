<?php

namespace App\Events\Notifications;

use App\Models\Notification;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NotificationCreated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Notification $notification;
    public ?array $actorData;
    public ?int $unreadCount;

    /**
     * Create a new event instance.
     */
    public function __construct(Notification $notification, ?array $actorData = null, ?int $unreadCount = null)
    {
        $this->notification = $notification;
        $this->actorData = $actorData;
        $this->unreadCount = $unreadCount;
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("user.{$this->notification->idacct}"),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'NotificationCreated';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->notification->id,
            'idacct' => $this->notification->idacct,
            'type' => $this->notification->type,
            'category' => $this->notification->category,
            'title' => $this->notification->title,
            'body' => $this->notification->body,
            'priority' => $this->notification->priority,
            'actor' => $this->actorData ?? [
                'id' => $this->notification->actor_idacct,
                'name' => null,
                'avatar_url' => null,
            ],
            'resource' => [
                'type' => $this->notification->resource_type,
                'id' => $this->notification->resource_id,
            ],
            'data' => $this->notification->data,
            'is_actionable' => (bool) $this->notification->is_actionable,
            'action_state' => $this->notification->action_state,
            'read_at' => null,
            'is_read' => false,
            'created_at' => $this->notification->created_at?->toISOString() ?? now()->toISOString(),
            'time_ago' => 'Just now',
            'unread_count' => $this->unreadCount,
        ];
    }
}
