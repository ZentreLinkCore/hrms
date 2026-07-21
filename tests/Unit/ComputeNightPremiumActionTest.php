<?php

namespace Tests\Unit;

use App\Actions\Timesheet\ComputeNightPremiumAction;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class ComputeNightPremiumActionTest extends TestCase
{
    private function c(string $s): Carbon
    {
        return Carbon::parse($s);
    }

    /** Ground truth captured from the original HandleTimesheet::calculateNightPremium. */
    public function test_full_night_shift_overlap(): void
    {
        // Worked 10pm–7am; night window 10pm–6am → 8h premium.
        $r = ComputeNightPremiumAction::execute(
            $this->c('2026-01-01 22:00:00'), $this->c('2026-01-02 07:00:00'),
            $this->c('2026-01-01 22:00:00'), $this->c('2026-01-02 07:00:00'),
            $this->c('2026-01-01 22:00:00'), $this->c('2026-01-02 06:00:00')
        );
        $this->assertSame(['hhmm' => '08:00', 'hrs' => '8.00'], $r);
    }

    public function test_day_shift_no_overlap_returns_dash(): void
    {
        $r = ComputeNightPremiumAction::execute(
            $this->c('2026-01-01 08:00:00'), $this->c('2026-01-01 17:00:00'),
            $this->c('2026-01-01 08:00:00'), $this->c('2026-01-01 17:00:00'),
            $this->c('2026-01-01 22:00:00'), $this->c('2026-01-02 06:00:00')
        );
        $this->assertSame('-', $r);
    }

    public function test_partial_overlap_until_2am(): void
    {
        // Worked 6pm–2am → night portion 10pm–2am = 4h.
        $r = ComputeNightPremiumAction::execute(
            $this->c('2026-01-01 18:00:00'), $this->c('2026-01-02 02:00:00'),
            $this->c('2026-01-01 18:00:00'), $this->c('2026-01-02 02:00:00'),
            $this->c('2026-01-01 22:00:00'), $this->c('2026-01-02 06:00:00')
        );
        $this->assertSame(['hhmm' => '04:00', 'hrs' => '4.00'], $r);
    }

    public function test_late_time_in_shrinks_premium(): void
    {
        // Time-in 11pm instead of 10pm → 7h premium (11pm–6am).
        $r = ComputeNightPremiumAction::execute(
            $this->c('2026-01-01 22:00:00'), $this->c('2026-01-02 06:00:00'),
            $this->c('2026-01-01 23:00:00'), $this->c('2026-01-02 06:00:00'),
            $this->c('2026-01-01 22:00:00'), $this->c('2026-01-02 06:00:00')
        );
        $this->assertSame(['hhmm' => '07:00', 'hrs' => '7.00'], $r);
    }
}
