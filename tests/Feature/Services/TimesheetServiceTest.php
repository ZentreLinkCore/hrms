<?php

namespace Tests\Feature\Services;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Domain\Services\Timesheet\TimesheetService;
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
        $result = TimesheetService::timesheet_details($period, $employees);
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
     * Helper to invoke private/protected static methods.
     */
    private function invokePrivateMethod($method, $args = [])
    {
        $ref = new \ReflectionClass(TimesheetService::class);
        $m = $ref->getMethod($method);
        $m->setAccessible(true);
        return $m->invokeArgs(null, $args);
    }
}
