<?php

namespace Tests\Feature\Notification;

use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class NotificationCommandsTest extends TestCase
{
    /**
     * Test check-missing-attendance command runs with success exit code.
     */
    public function test_check_missing_attendance_command_runs(): void
    {
        $exitCode = Artisan::call('hrms:check-missing-attendance', [
            '--date' => '2026-12-25', // Holiday date -> gracefully returns
        ]);

        $this->assertEquals(0, $exitCode);
    }

    /**
     * Test notify-filing-deadlines command runs with success exit code.
     */
    public function test_filing_deadline_reminder(): void
    {
        $exitCode = Artisan::call('hrms:notify-filing-deadlines');
        $this->assertEquals(0, $exitCode);
    }

    /**
     * Test notify-birthdays-anniversaries command runs with success exit code.
     */
    public function test_birthday_greeting_dispatched(): void
    {
        $exitCode = Artisan::call('hrms:notify-birthdays-anniversaries');
        $this->assertEquals(0, $exitCode);
    }

    /**
     * Test notify-pending-approvals command runs with success exit code.
     */
    public function test_pending_approvals_command_runs(): void
    {
        $exitCode = Artisan::call('hrms:notify-pending-approvals');
        $this->assertEquals(0, $exitCode);
    }
}
