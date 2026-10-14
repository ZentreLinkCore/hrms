<?php

namespace Tests\Unit;

use App\Models\Notification;
use App\Models\NotificationPreference;
use App\Models\NotificationSetting;
use Carbon\Carbon;
use Tests\TestCase;

class NotificationModelTest extends TestCase
{
    /**
     * Test Notification model attributes, fillables and casts.
     */
    public function test_notification_model_structure(): void
    {
        $notification = new Notification([
            'idacct' => 42,
            'type' => 'payroll.payslip_released',
            'category' => 'payroll_compensation',
            'title' => 'Payslip Released',
            'body' => 'Your payslip is available',
            'priority' => 'normal',
            'actor_idacct' => 1,
            'resource_type' => 'payslip',
            'resource_id' => 100,
            'data' => ['period_id' => 12],
            'dedup_key' => 'payslip_12_42',
            'is_actionable' => true,
            'status' => 1,
        ]);

        $this->assertEquals(42, $notification->idacct);
        $this->assertEquals('payroll.payslip_released', $notification->type);
        $this->assertEquals('payroll_compensation', $notification->category);
        $this->assertTrue($notification->is_actionable);
        $this->assertEquals(['period_id' => 12], $notification->data);
        $this->assertEquals(1, $notification->status);
    }

    /**
     * Test NotificationSetting model and DND window calculation.
     */
    public function test_notification_setting_dnd_calculation(): void
    {
        $setting = new NotificationSetting([
            'idacct' => 42,
            'dnd_enabled' => true,
            'dnd_start_time' => '22:00:00',
            'dnd_end_time' => '07:00:00',
            'reminder_missing_attendance' => true,
            'reminder_filing_deadlines' => true,
            'reminder_lead_hours' => 4,
        ]);

        $this->assertTrue($setting->dnd_enabled);
        $this->assertEquals(4, $setting->reminder_lead_hours);

        // Test DND active at 23:30 (overnight)
        Carbon::setTestNow(Carbon::parse('2026-10-14 23:30:00'));
        $this->assertTrue($setting->isDndActiveNow());

        // Test DND active at 05:00 (early morning)
        Carbon::setTestNow(Carbon::parse('2026-10-14 05:00:00'));
        $this->assertTrue($setting->isDndActiveNow());

        // Test DND inactive at 14:00 (midday)
        Carbon::setTestNow(Carbon::parse('2026-10-14 14:00:00'));
        $this->assertFalse($setting->isDndActiveNow());

        // Clear mocked time
        Carbon::setTestNow(null);
    }

    /**
     * Test NotificationPreference model attributes.
     */
    public function test_notification_preference_structure(): void
    {
        $preference = new NotificationPreference([
            'idacct' => 42,
            'category' => 'hr_lifecycle',
            'channel_in_app' => true,
            'channel_push' => true,
            'channel_email' => false,
            'is_mandatory' => true,
        ]);

        $this->assertEquals(42, $preference->idacct);
        $this->assertEquals('hr_lifecycle', $preference->category);
        $this->assertTrue($preference->channel_in_app);
        $this->assertTrue($preference->is_mandatory);
    }
}
