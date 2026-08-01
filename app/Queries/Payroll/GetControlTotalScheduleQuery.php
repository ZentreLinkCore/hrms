<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\PayrollRun;
use App\Models\PayrollRunDetail;
use App\Models\PayPeriod;
use App\Models\Unit;
use App\Queries\PayPeriod\HandlePayPeriodQuery;
use Illuminate\Support\Facades\DB;

/**
 * Control Total Schedule — per-department payroll aggregate.
 *
 * For each department that has employees in the payroll run, sums all
 * payroll_run_detail financial columns and attaches the department head's
 * name (from units.idhead → accounts).
 *
 * GET /api/payroll/payroll-reports/prooflist/control-total-schedule
 * Params: idperiod, from, to, cycle, department, search, page, per_page
 *
 * Response shape matches the frontend ControlTotalScheduleItem[] + ControlTotalSummary.
 */
class GetControlTotalScheduleQuery extends Query
{
    public static function execute($params = [])
    {
        // 1. Resolve payroll period
        $cutoff_period = HandlePayPeriodQuery::handlePeriod($params);
        if ($cutoff_period instanceof \Illuminate\Http\JsonResponse || !$cutoff_period || empty($cutoff_period['id'])) {
            return self::emptyResult($params);
        }

        $periodId = $cutoff_period['id'];
        $cycle    = $params['cycle'] ?? 'regular';

        // 2. Find the payroll run for this period + cycle
        $run = PayrollRun::where('idpayperiod', $periodId)->where('cycle', $cycle)->first();
        if (!$run) {
            return array_merge(['period' => self::periodShape($cutoff_period), 'run' => null], self::emptyPayload());
        }

        // 3. Load all run details joined to vw_accounts_details (for unit/unit_id/fullname/position)
        //    and accounts (for bank_name) — bank_name on accounts determines payout method.
        $details = DB::table('payroll_run_detail as prd')
            ->join('vw_accounts_details as vad', 'prd.idacct', '=', 'vad.id')
            ->leftJoin('accounts', 'prd.idacct', '=', 'accounts.id')
            ->leftJoin('banklist', 'accounts.bankid', '=', 'banklist.id')
            ->where('prd.idpayrun', $run->id)
            ->select(
                'vad.unit_id',
                'vad.unit',
                'prd.basic_pay',
                'prd.ot_pay',
                'prd.night_diff_pay',
                'prd.holiday_pay',
                'prd.leave_pay',
                'prd.adjustments',
                'prd.gross_pay',
                // Statutory EE
                'prd.sss_ee',
                'prd.philhealth_ee',
                'prd.pagibig_ee',
                // Statutory ER
                'prd.sss_er',
                'prd.philhealth_er',
                'prd.pagibig_er',
                // Deductions
                'prd.withholding_tax',
                'prd.loans',
                'prd.other_deductions',
                'prd.late_deduction',
                'prd.undertime_deduction',
                'prd.absent_deduction',
                'prd.total_deductions',
                'prd.net_pay',
                // Payout method: employees with bank_account get bank transfer
                'banklist.bank as bank_name',
                'accounts.bank_account'
            )
            ->get();

        if ($details->isEmpty()) {
            return array_merge(['period' => self::periodShape($cutoff_period), 'run' => self::runShape($run)], self::emptyPayload());
        }

        // 4. Fetch all units (departments) in one query to get code + department head
        $unitIds = $details->pluck('unit_id')->filter()->unique()->values()->all();
        $units   = Unit::whereIn('units.id', $unitIds)
            ->leftJoin('accounts as head_acct', 'units.idhead', '=', 'head_acct.id')
            ->select(
                'units.id',
                'units.name',
                DB::raw("CONCAT(head_acct.fname, ' ', head_acct.lname) as head_name"),
                'head_acct.pic as head_pic'
            )
            ->get()
            ->keyBy('id');

        // 5. Group payroll details by unit_id and compute per-department aggregates
        $grouped = $details->groupBy('unit_id');

        $items = [];
        $idx   = 1;

        foreach ($grouped as $unitId => $rows) {
            $unit     = $units->get($unitId);
            $unitName = $rows->first()->unit ?? 'Unknown Department';
            $unitCode = $unit ? strtoupper(substr(str_replace(' ', '', $unit->name ?? $unitName), 0, 4)) : 'DEPT';

            $headcount      = $rows->count();
            $basic_pay      = round($rows->sum('basic_pay'), 2);
            $ot_pay         = round($rows->sum('ot_pay'), 2);
            // Allowances = night diff + holiday pay + leave pay + adjustments (non-OT misc earnings)
            $allowances     = round(
                $rows->sum('night_diff_pay') + $rows->sum('holiday_pay') +
                $rows->sum('leave_pay') + $rows->sum('adjustments'),
                2
            );
            $gross_pay      = round($rows->sum('gross_pay'), 2);
            $sss_ee         = round($rows->sum('sss_ee'), 2);
            $sss_er         = round($rows->sum('sss_er'), 2);
            $philhealth_ee  = round($rows->sum('philhealth_ee'), 2);
            $philhealth_er  = round($rows->sum('philhealth_er'), 2);
            $pagibig_ee     = round($rows->sum('pagibig_ee'), 2);
            $pagibig_er     = round($rows->sum('pagibig_er'), 2);
            $tax_wh         = round($rows->sum('withholding_tax'), 2);
            $other_deductions = round(
                $rows->sum('loans') + $rows->sum('other_deductions') +
                $rows->sum('late_deduction') + $rows->sum('undertime_deduction') +
                $rows->sum('absent_deduction'),
                2
            );
            $total_deductions = round($rows->sum('total_deductions'), 2);
            $net_pay          = round($rows->sum('net_pay'), 2);

            // Bank payout = net pay of employees with a bank account; cash payout = the rest
            $bank_payout = round($rows->filter(fn($r) => !empty($r->bank_name) && !empty($r->bank_account))
                ->sum('net_pay'), 2);
            $cash_payout = round($net_pay - $bank_payout, 2);

            // Run status maps to department-level status
            $status = 'Draft';
            if ((int) $run->status === 1) {
                $status = 'Finalized';
            }

            $items[] = [
                'id'              => $idx++,
                'department_id'   => (int) $unitId,
                'department_code' => $unitCode,
                'department_name' => $unitName,
                'department_head' => [
                    'name'        => $unit ? ($unit->head_name ?? '—') : '—',
                    'profile_img' => null, // profile photos are not stored in accounts.pic path accessible here
                ],
                'headcount'         => $headcount,
                'basic_pay'         => $basic_pay,
                'ot_pay'            => $ot_pay,
                'allowances'        => $allowances,
                'gross_pay'         => $gross_pay,
                'sss_ee'            => $sss_ee,
                'sss_er'            => $sss_er,
                'philhealth_ee'     => $philhealth_ee,
                'philhealth_er'     => $philhealth_er,
                'pagibig_ee'        => $pagibig_ee,
                'pagibig_er'        => $pagibig_er,
                'tax_wh'            => $tax_wh,
                'other_deductions'  => $other_deductions,
                'total_deductions'  => $total_deductions,
                'net_pay'           => $net_pay,
                'bank_payout'       => $bank_payout,
                'cash_payout'       => $cash_payout,
                'status'            => $status,
            ];
        }

        // 6. Apply search / department filter
        $search = strtolower(trim((string) ($params['search'] ?? '')));
        $deptFilter = (string) ($params['department'] ?? '');
        if ($search !== '' || $deptFilter !== '') {
            $items = array_values(array_filter($items, function ($item) use ($search, $deptFilter) {
                if ($deptFilter !== '' && (string) $item['department_id'] !== $deptFilter) {
                    return false;
                }
                if ($search !== '') {
                    return str_contains(strtolower($item['department_name']), $search)
                        || str_contains(strtolower($item['department_code']), $search)
                        || str_contains(strtolower($item['department_head']['name']), $search);
                }
                return true;
            }));
        }

        // 7. Compute summary totals
        $sum     = fn($k) => round(array_sum(array_column($items, $k)), 2);
        $summary = [
            'total_headcount'       => array_sum(array_column($items, 'headcount')),
            'total_basic_pay'       => $sum('basic_pay'),
            'total_ot_pay'          => $sum('ot_pay'),
            'total_allowances'      => $sum('allowances'),
            'total_gross_pay'       => $sum('gross_pay'),
            'total_sss_ee'          => $sum('sss_ee'),
            'total_sss_er'          => $sum('sss_er'),
            'total_philhealth_ee'   => $sum('philhealth_ee'),
            'total_philhealth_er'   => $sum('philhealth_er'),
            'total_pagibig_ee'      => $sum('pagibig_ee'),
            'total_pagibig_er'      => $sum('pagibig_er'),
            'total_tax_wh'          => $sum('tax_wh'),
            'total_other_deductions'=> $sum('other_deductions'),
            'total_deductions'      => $sum('total_deductions'),
            'total_net_pay'         => $sum('net_pay'),
            'total_bank_payout'     => $sum('bank_payout'),
            'total_cash_payout'     => $sum('cash_payout'),
        ];

        // 8. Resolve the period shape for the frontend
        $payPeriod  = PayPeriod::find($periodId);
        $periodData = self::periodShape($cutoff_period, $payPeriod);

        return [
            'period'  => $periodData,
            'run'     => self::runShape($run),
            'items'   => $items,
            'summary' => $summary,
        ];
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    private static function periodShape(array $cutoff, $model = null): array
    {
        try {
            $s      = \Carbon\Carbon::parse($cutoff['period_start']);
            $e      = \Carbon\Carbon::parse($cutoff['period_end']);
            $half   = $s->day <= 15 ? '1st Half' : '2nd Half';
            $ppCode = $model?->period ?? ('PP-' . $cutoff['period_start']);
            $name   = $s->format('F j') . ' - ' . $e->format('F j, Y') . ' (' . $half . ')';
            $status = 'Draft';
            if ($model && (int) $model->pay_process_status === 1) {
                $status = 'Processing';
            }
            if ($model && (int) $model->status === 1) {
                $status = 'Closed';
            }
        } catch (\Throwable $ex) {
            $ppCode = 'PP-' . ($cutoff['id'] ?? 0);
            $name   = ($cutoff['period_start'] ?? '') . ' - ' . ($cutoff['period_end'] ?? '');
            $status = 'Draft';
        }

        return [
            'id'           => $cutoff['id'],
            'code'         => $ppCode,
            'name'         => $name,
            'period_start' => $cutoff['period_start'],
            'period_end'   => $cutoff['period_end'],
            'payout_date'  => $model?->paydate ?? null,
            'status'       => $status,
        ];
    }

    private static function runShape($run): array
    {
        return [
            'id'     => $run->id,
            'cycle'  => $run->cycle,
            'status' => (int) $run->status === 1 ? 'final' : 'draft',
        ];
    }

    private static function emptyPayload(): array
    {
        return [
            'items'   => [],
            'summary' => [
                'total_headcount'        => 0,
                'total_basic_pay'        => 0.00,
                'total_ot_pay'           => 0.00,
                'total_allowances'       => 0.00,
                'total_gross_pay'        => 0.00,
                'total_sss_ee'           => 0.00,
                'total_sss_er'           => 0.00,
                'total_philhealth_ee'    => 0.00,
                'total_philhealth_er'    => 0.00,
                'total_pagibig_ee'       => 0.00,
                'total_pagibig_er'       => 0.00,
                'total_tax_wh'           => 0.00,
                'total_other_deductions' => 0.00,
                'total_deductions'       => 0.00,
                'total_net_pay'          => 0.00,
                'total_bank_payout'      => 0.00,
                'total_cash_payout'      => 0.00,
            ],
        ];
    }

    private static function emptyResult(array $params): array
    {
        return [
            'period'  => [
                'id'           => 0,
                'code'         => '',
                'name'         => '',
                'period_start' => $params['from'] ?? '',
                'period_end'   => $params['to'] ?? '',
                'payout_date'  => null,
                'status'       => 'Draft',
            ],
            'run'     => null,
            'items'   => [],
            'summary' => array_merge([], self::emptyPayload()['summary']),
        ];
    }
}
