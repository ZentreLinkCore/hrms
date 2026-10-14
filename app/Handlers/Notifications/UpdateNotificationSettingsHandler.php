<?php

namespace App\Handlers\Notifications;

use App\Handlers\Handler;
use App\Models\NotificationSetting;
use App\Queries\Notifications\GetNotificationSettingsQuery;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UpdateNotificationSettingsHandler extends Handler
{
    /**
     * Update master notification delivery and schedule settings for the user.
     *
     * @param array $params ['idacct' => int, 'settings' => array]
     * @return array
     * @throws Exception
     */
    public static function execute($params = []): array
    {
        $idacct = (int) ($params['idacct'] ?? 0);
        $settingsData = $params['settings'] ?? [];

        if (!$idacct) {
            throw new Exception("Account ID is required.");
        }

        if (!Schema::hasTable('notification_settings')) {
            return GetNotificationSettingsQuery::execute(['idacct' => $idacct]);
        }

        return DB::transaction(function () use ($idacct, $settingsData) {
            $allowedFields = [
                'dnd_enabled',
                'dnd_start_time',
                'dnd_end_time',
                'email_notifications_enabled',
                'push_notifications_enabled',
                'in_app_notifications_enabled',
                'reminder_missing_attendance',
                'reminder_filing_deadlines',
                'reminder_lead_hours',
                'birthday_privacy_opt_out',
                'anniversary_privacy_opt_out',
            ];

            $updatePayload = [];
            foreach ($allowedFields as $field) {
                if (array_key_exists($field, $settingsData)) {
                    $updatePayload[$field] = $settingsData[$field];
                }
            }

            if (!empty($updatePayload)) {
                $updatePayload['status'] = 1;
                NotificationSetting::updateOrCreate(
                    ['idacct' => $idacct],
                    $updatePayload
                );
            }

            return GetNotificationSettingsQuery::execute(['idacct' => $idacct]);
        });
    }
}
