<?php

namespace App\Handlers\Notifications;

use App\Events\Notifications\NotificationCountUpdated;
use App\Handlers\Handler;
use App\Models\Notification;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DismissNotificationHandler extends Handler
{
    /**
     * Soft-delete/dismiss a notification record for the authenticated user.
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

            // Soft-delete in SubHRMS convention: set status = 0
            $notification->status = 0;
            $notification->save();

            $unreadCount = Notification::where('idacct', $idacct)
                ->active()
                ->unread()
                ->count();

            DB::afterCommit(function () use ($idacct, $unreadCount) {
                try {
                    broadcast(new NotificationCountUpdated($idacct, $unreadCount));
                } catch (\Throwable $e) {
                    // Ignore broadcast errors
                }
            });

            return [
                'success' => true,
                'id' => $id,
                'unread_count' => $unreadCount,
            ];
        });
    }
}
