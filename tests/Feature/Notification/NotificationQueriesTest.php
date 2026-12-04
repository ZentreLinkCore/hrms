<?php

namespace Tests\Feature\Notification;

use App\Queries\Notifications\GetNotificationCountQuery;
use App\Queries\Notifications\GetNotificationsQuery;
use App\Queries\Notifications\GetNotificationSettingsQuery;
use Tests\TestCase;

class NotificationQueriesTest extends TestCase
{
    /**
     * Test GetNotificationsQuery structure and empty/default return.
     */
    public function test_get_notifications_query_structure(): void
    {
        $result = GetNotificationsQuery::execute(['idacct' => 42, 'page' => 1, 'per_page' => 10]);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('data', $result);
        $this->assertArrayHasKey('current_page', $result);
        $this->assertArrayHasKey('last_page', $result);
        $this->assertArrayHasKey('per_page', $result);
        $this->assertArrayHasKey('total', $result);
        $this->assertEquals(1, $result['current_page']);
        $this->assertEquals(10, $result['per_page']);
    }

    /**
     * Test GetNotificationCountQuery returns count and all 7 standard categories.
     */
    public function test_get_notification_count_query_structure(): void
    {
        $result = GetNotificationCountQuery::execute(['idacct' => 42]);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('total_unread', $result);
        $this->assertArrayHasKey('by_category', $result);

        $categories = [
            'applications_approvals',
            'attendance',
            'payroll_compensation',
            'announcements',
            'hr_lifecycle',
            'system_alerts',
            'messages',
        ];

        foreach ($categories as $cat) {
            $this->assertArrayHasKey($cat, $result['by_category']);
        }
    }

    /**
     * Test GetNotificationSettingsQuery returns master settings and mandatory categories.
     */
    public function test_get_notification_settings_defaults_and_mandatory_protection(): void
    {
        $result = GetNotificationSettingsQuery::execute(['idacct' => 42]);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('settings', $result);
        $this->assertArrayHasKey('preferences', $result);

        $settings = $result['settings'];
        $this->assertFalse($settings['dnd_enabled']);
        $this->assertEquals('22:00:00', $settings['dnd_start_time']);
        $this->assertEquals(4, $settings['reminder_lead_hours']);

        $preferences = collect($result['preferences'])->keyBy('category');

        $this->assertTrue($preferences->has('hr_lifecycle'));
        $this->assertTrue($preferences->get('hr_lifecycle')['is_mandatory']);
        $this->assertTrue($preferences->get('hr_lifecycle')['channel_in_app']);

        $this->assertTrue($preferences->has('system_alerts'));
        $this->assertTrue($preferences->get('system_alerts')['is_mandatory']);

        $this->assertFalse($preferences->get('attendance')['is_mandatory']);
    }
}
