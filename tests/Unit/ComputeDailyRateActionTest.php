<?php

namespace Tests\Unit;

use App\Actions\Payroll\ComputeDailyRateAction;
use PHPUnit\Framework\TestCase;

class ComputeDailyRateActionTest extends TestCase
{
    public function test_computes_daily_and_hourly_from_days_month(): void
    {
        // 30000 / 26 = 1153.8462 ; / 8 = 144.2308
        $rates = ComputeDailyRateAction::execute(30000, 26);
        $this->assertSame(1153.8462, $rates['daily']);
        $this->assertSame(144.2308, $rates['hourly']);
    }

    public function test_falls_back_to_standard_factor_when_days_empty(): void
    {
        // 30000 / 26.0833 = 1150.16...
        $expectedDaily = round(30000 / ComputeDailyRateAction::DEFAULT_DAYS_PER_MONTH, 4);
        $this->assertSame($expectedDaily, ComputeDailyRateAction::execute(30000, null)['daily']);
        $this->assertSame($expectedDaily, ComputeDailyRateAction::execute(30000, '')['daily']);
        $this->assertSame($expectedDaily, ComputeDailyRateAction::execute(30000, 0)['daily']);
    }

    public function test_zero_salary_yields_zero_rates(): void
    {
        $rates = ComputeDailyRateAction::execute(0, 26);
        $this->assertSame(0.00, $rates['daily']);
        $this->assertSame(0.00, $rates['hourly']);
    }

    public function test_hourly_from_daily_helper(): void
    {
        $this->assertSame(150.00, ComputeDailyRateAction::hourlyFromDaily(1200));
    }

    public function test_default_factor_is_313_over_12(): void
    {
        $this->assertSame(26.0833, ComputeDailyRateAction::DEFAULT_DAYS_PER_MONTH);
    }
}
