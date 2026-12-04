<?php

namespace Tests\Feature\Notification;

use App\Actions\Notifications\CreateNotificationAction;
use App\Models\Notification;
use App\Models\NotificationPreference;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class CreateNotificationActionTest extends TestCase
{
    /**
     * Test mandatory category logic in CreateNotificationAction.
     */
    public function test_mandatory_category_detection(): void
    {
        $reflection = new \ReflectionClass(CreateNotificationAction::class);
        $method = $reflection->getMethod('isCategoryMandatory');
        $method->setAccessible(true);

        $this->assertTrue($method->invoke(null, 'hr_lifecycle', 'hr.disciplinary_action'));
        $this->assertTrue($method->invoke(null, 'hr_lifecycle', 'hr.nte_notice'));
        $this->assertTrue($method->invoke(null, 'hr_lifecycle', 'hr.incident_report'));
        $this->assertTrue($method->invoke(null, 'system_alerts', 'system.security_alert'));
        $this->assertFalse($method->invoke(null, 'payroll_compensation', 'payroll.payslip_released'));
        $this->assertFalse($method->invoke(null, 'attendance', 'timekeeping.missing_time_in'));
    }

    /**
     * Test notification creation skips if muted and not mandatory.
     */
    public function test_muted_channel_skips_non_mandatory_notification(): void
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('notifications') || !\Illuminate\Support\Facades\Schema::hasTable('notification_preferences')) {
            $this->markTestSkipped('Database tables pending migration.');
        }

        // Create a muted preference for account 9999
        NotificationPreference::create([
            'idacct' => 9999,
            'category' => 'attendance',
            'channel_in_app' => false,
            'is_mandatory' => false,
            'status' => 1,
        ]);

        $notification = CreateNotificationAction::execute(
            9999,
            'timekeeping.missing_time_in',
            'attendance',
            'Alert',
            'Missing time in',
            ['broadcast' => false]
        );

        $this->assertNull($notification);
    }
}
