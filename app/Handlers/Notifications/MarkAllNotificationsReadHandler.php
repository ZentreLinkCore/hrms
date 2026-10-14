<?php

namespace App\Handlers\Notifications;

use App\Events\Notifications\NotificationCountUpdated;
use App\Handlers\Handler;
use App\Models\Notification;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MarkAllNotificationsReadHandler extends Handler
{
    /**
     * Mark all unread notifications as read for the authenticated user.
     *
     * @param array $params ['idacct' => int, 'category' => string|null]
     * @return array
     */
    public static function execute($params = []): array
    {
        $idacct = (int) ($params['idacct'] ?? 0);
        $category = $params['category'] ?? null;

        if (!$idacct) {
            throw new Exception("Account ID is required.");
        }

        if (!Schema::hasTable('notifications')) {
            return [
                'success' => true,
                'updated_count' => 0,
                'unread_count' => 0,
            ];
        }

        return DB::transaction(function () use ($idacct, $category) {
            $query = Notification::where('idacct', $idacct)
                ->active()
                ->unread();

            if (!empty($category) && $category !== 'all') {
                $query->where('category', $category);
            }

            $count = $query->update(['read_at' => Carbon::now()]);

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
                'updated_count' => $count,
                'unread_count' => $unreadCount,
            ];
        });
    }
}
