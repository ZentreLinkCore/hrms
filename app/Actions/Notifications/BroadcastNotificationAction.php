<?php

namespace App\Actions\Notifications;

use App\Actions\Action;
use App\Events\Notifications\NotificationCountUpdated;
use App\Events\Notifications\NotificationCreated;
use App\Models\Notification;
use Illuminate\Support\Facades\Log;
use Throwable;

class BroadcastNotificationAction extends Action
{
    /**
     * Broadcast notification created and updated unread count to user private channel.
     *
     * @param Notification $notification
     * @param int|null $unreadCount
     * @param array|null $actorData
     * @return void
     */
    public static function execute(Notification $notification, ?int $unreadCount = null, ?array $actorData = null): void
    {
        try {
            // Broadcast the notification payload
            event(new NotificationCreated($notification, $actorData, $unreadCount));

            // If an unread count is provided or calculable, broadcast count update
            if ($unreadCount !== null) {
                event(new NotificationCountUpdated($notification->idacct, $unreadCount));
            }
        } catch (Throwable $e) {
            // Never fail caller business logic if broadcasting fails
            Log::warning("WebSocket notification broadcast failed for account [{$notification->idacct}]: " . $e->getMessage(), [
                'notification_id' => $notification->id,
                'type' => $notification->type,
            ]);
        }
    }
}
