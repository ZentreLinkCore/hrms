<?php

namespace Tests\Unit;

use App\Actions\Timesheet\ComputeHoursDurationAction;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class ComputeHoursDurationActionTest extends TestCase
{
    /** Ground truth captured from the original HandleTimesheet::calculateHrs. */
    public function test_full_day_span(): void
    {
        $r = ComputeHoursDurationAction::execute(Carbon::parse('2026-01-01 08:00:00'), Carbon::parse('2026-01-01 17:00:00'));
        $this->assertSame(['hhmm' => '09:00', 'hrs' => '9.00'], $r);
    }

    public function test_span_crossing_midnight(): void
    {
        $r = ComputeHoursDurationAction::execute(Carbon::parse('2026-01-01 22:00:00'), Carbon::parse('2026-01-02 06:00:00'));
        $this->assertSame(['hhmm' => '08:00', 'hrs' => '8.00'], $r);
    }

    public function test_zero_span_returns_dash(): void
    {
        $this->assertSame('-', ComputeHoursDurationAction::execute(Carbon::parse('2026-01-01 08:00:00'), Carbon::parse('2026-01-01 08:00:00')));
    }

    public function test_negative_span_returns_dash(): void
    {
        $this->assertSame('-', ComputeHoursDurationAction::execute(Carbon::parse('2026-01-01 17:00:00'), Carbon::parse('2026-01-01 08:00:00')));
    }

    public function test_partial_hour(): void
    {
        $r = ComputeHoursDurationAction::execute(Carbon::parse('2026-01-01 08:00:00'), Carbon::parse('2026-01-01 08:45:00'));
        $this->assertSame(['hhmm' => '00:45', 'hrs' => '0.75'], $r);
    }
}
