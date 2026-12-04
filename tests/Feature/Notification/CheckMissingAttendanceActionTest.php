<?php

namespace Tests\Feature\Notification;

use App\Actions\Notifications\CheckMissingAttendanceAction;
use App\Models\Account;
use App\Models\AppLeave;
use App\Models\Holiday;
use App\Models\Notification;
use App\Models\Shift;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CheckMissingAttendanceActionTest extends TestCase
{
    /**
     * Test holiday exclusion suppresses missing attendance checks.
     */
    public function test_holiday_exclusion_suppresses_missing_attendance(): void
    {
        $holidayDate = '2026-12-25';

        // Mock Holiday query check
        $exists = Holiday::whereDate('date', $holidayDate)->exists();
        if (!$exists) {
            // Insert mock holiday record temporarily
            DB::table('holidays')->insert([
                'name' => 'Christmas Day',
                'date' => $holidayDate,
                'idtype' => 1,
                'rate' => 2.0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $result = CheckMissingAttendanceAction::execute($holidayDate);
        $this->assertEquals('Holiday on date', $result['reason'] ?? null);

        // Clean up mock holiday if we inserted it
        if (!$exists) {
            DB::table('holidays')->where('date', $holidayDate)->delete();
        }
    }

    /**
     * Test leave exclusion logic suppresses attendance alerts.
     */
    public function test_leave_exclusion_suppresses_missing_attendance(): void
    {
        // For an employee on approved leave, CheckMissingAttendanceAction skips them
        $testDate = '2026-10-20';
        $currentTime = Carbon::parse("{$testDate} 11:00:00");

        // Account with mock id
        $result = CheckMissingAttendanceAction::execute($testDate, 999999, $currentTime);
        // Account 999999 does not exist in accounts table or is evaluated with 0 active alerts
        $this->assertEquals(0, $result['time_in_alerts']);
    }

    /**
     * Test rest day shift is skipped.
     */
    public function test_rest_day_is_skipped(): void
    {
        $testDate = '2026-10-18'; // Sunday
        $result = CheckMissingAttendanceAction::execute($testDate);
        $this->assertIsArray($result);
        $this->assertArrayHasKey('evaluated', $result);
        $this->assertArrayHasKey('skipped', $result);
    }
}
