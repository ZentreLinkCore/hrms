<?php

namespace Tests\Unit;

use App\Actions\Payroll\ComputeWithholdingTaxAction;
use PHPUnit\Framework\TestCase;

class ComputeWithholdingTaxActionTest extends TestCase
{
    public function test_returns_zero_when_not_table_based(): void
    {
        $this->assertSame(0.00, ComputeWithholdingTaxAction::execute(50000, false));
    }

    public function test_returns_zero_below_first_bracket(): void
    {
        $this->assertSame(0.00, ComputeWithholdingTaxAction::execute(10417));
        $this->assertSame(0.00, ComputeWithholdingTaxAction::execute(10000));
    }

    public function test_fifteen_percent_bracket(): void
    {
        // (12000 - 10417) * 0.15 = 237.45
        $this->assertSame(237.45, ComputeWithholdingTaxAction::execute(12000));
    }

    public function test_twenty_percent_bracket(): void
    {
        // 937.50 + (20000 - 16667) * 0.20 = 1604.10
        $this->assertSame(1604.10, ComputeWithholdingTaxAction::execute(20000));
    }

    public function test_twenty_five_percent_bracket(): void
    {
        // 4270.83 + (40000 - 33333) * 0.25 = 5937.58
        $this->assertSame(5937.58, ComputeWithholdingTaxAction::execute(40000));
    }

    public function test_thirty_percent_bracket(): void
    {
        // 16770.83 + (100000 - 83333) * 0.30 = 21770.93
        $this->assertSame(21770.93, ComputeWithholdingTaxAction::execute(100000));
    }

    public function test_top_bracket(): void
    {
        // 91770.83 + (400000 - 333333) * 0.35 = 115104.28
        $this->assertSame(115104.28, ComputeWithholdingTaxAction::execute(400000));
    }

    public function test_bracket_boundaries_use_strict_greater_than(): void
    {
        // Exactly at a threshold does NOT enter the higher band (strict > comparison),
        // so the value is taxed under the band immediately below it.
        // 16667: not > 16667 → 15% band → (16667 - 10417) * 0.15 = 937.50
        $this->assertSame(937.50, ComputeWithholdingTaxAction::execute(16667));
        // 33333: not > 33333 → 20% band → 937.50 + (33333 - 16667) * 0.20 = 4270.70
        $this->assertSame(4270.70, ComputeWithholdingTaxAction::execute(33333));
    }
}
