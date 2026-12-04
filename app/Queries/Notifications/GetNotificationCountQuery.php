<?php

namespace App\Queries\Notifications;

use App\Models\Notification;
use App\Queries\Query;
use Illuminate\Support\Facades\Schema;

class GetNotificationCountQuery extends Query
{
    /**
     * Retrieve the unread count and category breakdown for the specified account.
     *
     * @param array $params ['idacct' => int]
     * @return array ['total_unread' => int, 'by_category' => array<string, int>]
     */
    public static function execute($params = []): array
    {
        $idacct = (int) ($params['idacct'] ?? 0);

        $byCategory = [
            'applications_approvals' => 0,
            'attendance' => 0,
            'payroll_compensation' => 0,
            'announcements' => 0,
            'hr_lifecycle' => 0,
            'system_alerts' => 0,
            'messages' => 0,
        ];

        if (!Schema::hasTable('notifications')) {
            return [
                'total_unread' => 0,
                'by_category' => $byCategory,
            ];
        }

        $unreadNotifications = Notification::where('idacct', $idacct)
            ->active()
            ->unread()
            ->select('category')
            ->get();

        $totalUnread = $unreadNotifications->count();

        $byCategory = [
            'applications_approvals' => 0,
            'attendance' => 0,
            'payroll_compensation' => 0,
            'announcements' => 0,
            'hr_lifecycle' => 0,
            'system_alerts' => 0,
            'messages' => 0,
        ];

        foreach ($unreadNotifications as $item) {
            $cat = (string) $item->category;
            if (isset($byCategory[$cat])) {
                $byCategory[$cat]++;
            } else {
                $byCategory[$cat] = 1;
            }
        }

        return [
            'total_unread' => $totalUnread,
            'by_category' => $byCategory,
        ];
    }
}
