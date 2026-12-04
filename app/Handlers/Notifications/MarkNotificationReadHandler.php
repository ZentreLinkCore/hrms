<?php

namespace App\Handlers\Notifications;

use App\Actions\Notifications\BroadcastNotificationAction;
use App\Events\Notifications\NotificationCountUpdated;
use App\Handlers\Handler;
use App\Models\Notification;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MarkNotificationReadHandler extends Handler
{
    /**
     * Mark a single notification as read for the authenticated user.
     *
     * @param array $params ['id' => int, 'idacct' => int]
     * @return array
     * @throws Exception
     */
    public static function execute($params = []): array
    {
        $id = (int) ($params['id'] ?? 0);
        $idacct = (int) ($params['idacct'] ?? 0);

        if (!$id || !$idacct) {
            throw new Exception("Notification ID and Account ID are required.");
        }

        if (!Schema::hasTable('notifications')) {
            return [
                'success' => true,
                'id' => $id,
                'read_at' => Carbon::now()->toIso8601String(),
                'unread_count' => 0,
            ];
        }

        return DB::transaction(function () use ($id, $idacct) {
            $notification = Notification::where('id', $id)->first();

            if (!$notification) {
                throw new Exception("Notification not found.");
            }

            // IDOR Protection: enforce that the notification belongs to the authenticated user
            if ((int) $notification->idacct !== $idacct) {
                throw new Exception("Unauthorized access to notification.", 403);
            }

            $data = is_array($notification->data) ? $notification->data : [];
            $needsSave = false;

            if (is_null($notification->read_at)) {
                $notification->read_at = Carbon::now();
                $needsSave = true;
            }

            if (!empty($data['unread_replies_count'])) {
                $data['unread_replies_count'] = 0;
                $notification->data = $data;
                $needsSave = true;
            }

            if ($needsSave) {
                $notification->save();
            }

            $unreadCount = Notification::where('idacct', $idacct)
                ->active()
                ->unread()
                ->count();

            // Broadcast count update after transaction
            DB::afterCommit(function () use ($idacct, $unreadCount) {
                try {
                    broadcast(new NotificationCountUpdated($idacct, $unreadCount));
                } catch (\Throwable $e) {
                    // Ignore broadcast driver failures
                }
            });

            return [
                'success' => true,
                'id' => $id,
                'read_at' => $notification->read_at->toIso8601String(),
                'unread_count' => $unreadCount,
            ];
        });
    }
}
