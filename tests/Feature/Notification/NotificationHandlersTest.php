<?php

namespace Tests\Feature\Notification;

use App\Handlers\Notifications\DismissNotificationHandler;
use App\Handlers\Notifications\MarkAllNotificationsReadHandler;
use App\Handlers\Notifications\MarkNotificationReadHandler;
use App\Handlers\Notifications\UpdateNotificationPreferencesHandler;
use App\Handlers\Notifications\UpdateNotificationSettingsHandler;
use Exception;
use Tests\TestCase;

class NotificationHandlersTest extends TestCase
{
    /**
     * Test mandatory category rejection when attempting to disable in-app channel.
     */
    public function test_mandatory_preference_guard_rejects_disable(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage('This notification category is mandatory for compliance and cannot be disabled.');

        UpdateNotificationPreferencesHandler::execute([
            'idacct' => 42,
            'category' => 'hr_lifecycle',
            'channel_in_app' => false,
        ]);
    }

    /**
     * Test valid non-mandatory preference update succeeds.
     */
    public function test_non_mandatory_preference_update_succeeds(): void
    {
        $result = UpdateNotificationPreferencesHandler::execute([
            'idacct' => 42,
            'category' => 'attendance',
            'channel_in_app' => false,
            'channel_push' => false,
        ]);

        $this->assertIsArray($result);
        $this->assertTrue($result['success']);
        $this->assertEquals('attendance', $result['category']);
        $this->assertFalse($result['channel_in_app']);
        $this->assertFalse($result['channel_push']);
    }

    /**
     * Test update settings handler returns updated defaults.
     */
    public function test_update_settings_handler(): void
    {
        $result = UpdateNotificationSettingsHandler::execute([
            'idacct' => 42,
            'settings' => [
                'dnd_enabled' => true,
                'dnd_start_time' => '23:00:00',
                'dnd_end_time' => '06:00:00',
            ],
        ]);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('settings', $result);
        $this->assertArrayHasKey('preferences', $result);
    }

    /**
     * Test MarkAllNotificationsReadHandler executes cleanly.
     */
    public function test_mark_all_read_handler(): void
    {
        $result = MarkAllNotificationsReadHandler::execute([
            'idacct' => 42,
            'category' => 'attendance',
        ]);

        $this->assertIsArray($result);
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('updated_count', $result);
        $this->assertArrayHasKey('unread_count', $result);
    }
}
