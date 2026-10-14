<?php

namespace App\Queries\Notifications;

use App\Models\NotificationPreference;
use App\Models\NotificationSetting;
use App\Queries\Query;
use Illuminate\Support\Facades\Schema;

class GetNotificationSettingsQuery extends Query
{
    /**
     * Standard category definitions with their default settings and mandatory status.
     */
    const STANDARD_CATEGORIES = [
        'applications_approvals' => [
            'name' => 'Approvals & Requests',
            'channel_in_app' => true,
            'channel_push' => true,
            'channel_email' => false,
            'is_mandatory' => false,
        ],
        'attendance' => [
            'name' => 'Attendance & Timekeeping',
            'channel_in_app' => true,
            'channel_push' => true,
            'channel_email' => false,
            'is_mandatory' => false,
        ],
        'payroll_compensation' => [
            'name' => 'Payroll & Payslips',
            'channel_in_app' => true,
            'channel_push' => true,
            'channel_email' => true,
            'is_mandatory' => false,
        ],
        'announcements' => [
            'name' => 'Announcements',
            'channel_in_app' => true,
            'channel_push' => true,
            'channel_email' => false,
            'is_mandatory' => false,
        ],
        'hr_lifecycle' => [
            'name' => 'HR & Disciplinary Notices',
            'channel_in_app' => true,
            'channel_push' => true,
            'channel_email' => false,
            'is_mandatory' => true,
        ],
        'system_alerts' => [
            'name' => 'System & Security Alerts',
            'channel_in_app' => true,
            'channel_push' => true,
            'channel_email' => true,
            'is_mandatory' => true,
        ],
        'messages' => [
            'name' => 'Workplace Chat & Mentions',
            'channel_in_app' => true,
            'channel_push' => true,
            'channel_email' => false,
            'is_mandatory' => false,
        ],
    ];

    /**
     * Retrieve the user's notification settings and category preferences.
     *
     * @param array $params ['idacct' => int]
     * @return array
     */
    public static function execute($params = []): array
    {
        $idacct = (int) ($params['idacct'] ?? 0);

        // 1. Master settings defaults
        $defaultSettings = [
            'dnd_enabled' => false,
            'dnd_start_time' => '22:00:00',
            'dnd_end_time' => '07:00:00',
            'email_notifications_enabled' => true,
            'push_notifications_enabled' => true,
            'in_app_notifications_enabled' => true,
            'reminder_missing_attendance' => true,
            'reminder_filing_deadlines' => true,
            'reminder_lead_hours' => 4,
            'birthday_privacy_opt_out' => false,
            'anniversary_privacy_opt_out' => false,
        ];

        if (Schema::hasTable('notification_settings')) {
            $settingRow = NotificationSetting::where('idacct', $idacct)->first();
            if ($settingRow) {
                $defaultSettings['dnd_enabled'] = (bool) $settingRow->dnd_enabled;
                $defaultSettings['dnd_start_time'] = (string) $settingRow->dnd_start_time;
                $defaultSettings['dnd_end_time'] = (string) $settingRow->dnd_end_time;
                $defaultSettings['email_notifications_enabled'] = (bool) $settingRow->email_notifications_enabled;
                $defaultSettings['push_notifications_enabled'] = (bool) $settingRow->push_notifications_enabled;
                $defaultSettings['in_app_notifications_enabled'] = (bool) $settingRow->in_app_notifications_enabled;
                $defaultSettings['reminder_missing_attendance'] = (bool) $settingRow->reminder_missing_attendance;
                $defaultSettings['reminder_filing_deadlines'] = (bool) $settingRow->reminder_filing_deadlines;
                $defaultSettings['reminder_lead_hours'] = (int) $settingRow->reminder_lead_hours;
                $defaultSettings['birthday_privacy_opt_out'] = (bool) $settingRow->birthday_privacy_opt_out;
                $defaultSettings['anniversary_privacy_opt_out'] = (bool) $settingRow->anniversary_privacy_opt_out;
            }
        }

        // 2. Category preferences
        $preferences = [];
        $userPrefs = collect();
        if (Schema::hasTable('notification_preferences')) {
            $userPrefs = NotificationPreference::where('idacct', $idacct)
                ->where('status', 1)
                ->get()
                ->keyBy('category');
        }

        foreach (self::STANDARD_CATEGORIES as $catKey => $defaults) {
            $userPref = $userPrefs->get($catKey);

            $inApp = $userPref ? (bool) $userPref->channel_in_app : $defaults['channel_in_app'];
            $push = $userPref ? (bool) $userPref->channel_push : $defaults['channel_push'];
            $email = $userPref ? (bool) $userPref->channel_email : $defaults['channel_email'];
            $isMandatory = $defaults['is_mandatory'];

            // Mandatory categories always enforce channel_in_app = true
            if ($isMandatory) {
                $inApp = true;
            }

            $preferences[] = [
                'category' => $catKey,
                'name' => $defaults['name'],
                'channel_in_app' => $inApp,
                'channel_push' => $push,
                'channel_email' => $email,
                'is_mandatory' => $isMandatory,
            ];
        }

        return [
            'settings' => $defaultSettings,
            'preferences' => $preferences,
        ];
    }
}
