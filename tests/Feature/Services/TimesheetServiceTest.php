<?php

namespace Tests\Feature\Services;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Domain\Handlers\Timesheet\HandleTimesheet;
use Carbon\Carbon;

class TimesheetServiceTest extends TestCase
{
    /**
     * Test timesheet_details returns empty array if employees is empty.
     */
    public function test_timesheet_details_returns_empty_if_no_employees()
    {
        $period = [
            'period_start' => '2024-06-01',
            'period_end' => '2024-06-15',
        ];
        $employees = [];
        $result = HandleTimesheet::timesheet_details($period, $employees);
        $this->assertIsArray($result);
        $this->assertEmpty($result);
    }

    /**
     * Test calculateHrs returns correct hours and minutes.
     */
    public function test_calculate_hrs_returns_correct_format()
    {
        $start = Carbon::parse('2024-06-01 08:00:00');
        $end = Carbon::parse('2024-06-01 17:30:00');
        $result = $this->invokePrivateMethod('calculateHrs', [$start, $end]);
        $this->assertEquals(['hhmm' => '09:30', 'hrs' => '9.50'], $result);
    }

    /**
     * Test convertDecimalToHrs returns correct string.
     */
    public function test_convert_decimal_to_hrs()
    {
        $result = $this->invokePrivateMethod('convertDecimalToHrs', [2.5]);
        $this->assertEquals('02:30', $result);
    }

    /**
     * Test handleApplication returns correct mapping.
     */
    public function test_handle_application_maps_by_date()
    {
        $app = [
            'data' => [
                ['date' => '2024-06-01', 'status' => 1],
                ['date' => '2024-06-02', 'status' => 0],
            ]
        ];
        $result = $this->invokePrivateMethod('handleApplication', [$app]);
        $this->assertArrayHasKey('2024-06-01', $result);
        $this->assertEquals(1, $result['2024-06-01']['status']);
    }

    /**
     * Test buildDayRecord when change shift is approved and employee worked.
     */
    public function test_build_day_record_with_change_shift_worked()
    {
        $date = '2024-06-03'; // Monday
        
        // Mock weekly schedule
        $schedule = [
            'Monday' => [
                'stime' => '08:00:00',
                'ftime' => '17:00:00',
                'reghrs' => 8,
                'type' => 'Regular'
            ]
        ];

        // Mock approved change shift
        $changeShift = [
            '2024-06-03' => [
                'status' => 1,
                'newshift_str' => 'CWW 11:30PM - 8:30AM',
                'new_stime' => '23:30:00',
                'new_ftime' => '08:30:00'
            ]
        ];

        // Mock timelogs (employee actually worked)
        $timelog = (object)[
            'date_in' => '2024-06-03',
            'date_out' => '2024-06-04',
            'timein' => '23:30:00',
            'timeout' => '08:30:00'
        ];
        $timelogs = collect([$date => $timelog]);

        $data = [
            'timelogs' => $timelogs,
            'schedule' => $schedule,
            'changeShift' => $changeShift,
            'holidays' => [],
            'adjustments' => [],
            'obt' => [],
            'leaves' => [],
            'carryover_adjustments' => collect(),
            'carryover_overtime' => collect(),
            'carryover_leaves' => collect(),
        ];

        $result = $this->invokePrivateMethod('buildDayRecord', [$date, $data]);
        
        $this->assertEquals('W', $result['status']);
        $this->assertEquals('-', $result['absent']);
    }

    /**
     * Test buildDayRecord when change shift is approved but employee did not work.
     */
    public function test_build_day_record_with_change_shift_absent()
    {
        $date = '2024-06-03'; // Monday
        
        // Mock weekly schedule
        $schedule = [
            'Monday' => [
                'stime' => '08:00:00',
                'ftime' => '17:00:00',
                'reghrs' => 8,
                'type' => 'Regular'
            ]
        ];

        // Mock approved change shift
        $changeShift = [
            '2024-06-03' => [
                'status' => 1,
                'newshift_str' => 'CWW 11:30PM - 8:30AM',
                'new_stime' => '23:30:00',
                'new_ftime' => '08:30:00'
            ]
        ];

        // Empty timelogs (employee did not work)
        $timelogs = collect();

        $data = [
            'timelogs' => $timelogs,
            'schedule' => $schedule,
            'changeShift' => $changeShift,
            'holidays' => [],
            'adjustments' => [],
            'obt' => [],
            'leaves' => [],
            'carryover_adjustments' => collect(),
            'carryover_overtime' => collect(),
            'carryover_leaves' => collect(),
        ];

        $result = $this->invokePrivateMethod('buildDayRecord', [$date, $data]);
        
        $this->assertEquals('A', $result['status']);
        $this->assertEquals(1, $result['absent']);
    }

    /**
     * Helper to invoke private/protected static methods.
     */
    private function invokePrivateMethod($method, $args = [])
    {
        $ref = new \ReflectionClass(HandleTimesheet::class);
        $m = $ref->getMethod($method);
        $m->setAccessible(true);
        return $m->invokeArgs(null, $args);
    }
}
