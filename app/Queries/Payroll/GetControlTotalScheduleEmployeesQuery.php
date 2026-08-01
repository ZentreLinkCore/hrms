<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\PayrollRun;
use App\Queries\PayPeriod\HandlePayPeriodQuery;
use Illuminate\Support\Facades\DB;

/**
 * Per-employee payroll line items for a specific department in a payroll run.
 *
 * GET /api/payroll/payroll-reports/prooflist/control-total-schedule/{departmentId}/employees
 * Params: idperiod, from, to, cycle, search, page, per_page
 *
 * Response shape matches the frontend DepartmentDetailItem[].
 */
class GetControlTotalScheduleEmployeesQuery extends Query
{
    public static function execute($departmentId, $params = [])
    {
        // 1. Resolve period
        $cutoff_period = HandlePayPeriodQuery::handlePeriod($params);
        if ($cutoff_period instanceof \Illuminate\Http\JsonResponse || !$cutoff_period || empty($cutoff_period['id'])) {
            return [];
        }

        $periodId = $cutoff_period['id'];
        $cycle    = $params['cycle'] ?? 'regular';

        // 2. Find payroll run
        $run = PayrollRun::where('idpayperiod', $periodId)->where('cycle', $cycle)->first();
        if (!$run) {
            return [];
        }

        // 3. Fetch employee details filtered to this department (unit_id)
        $rows = DB::table('payroll_run_detail as prd')
            ->join('vw_accounts_details as vad', 'prd.idacct', '=', 'vad.id')
            ->leftJoin('accounts', 'prd.idacct', '=', 'accounts.id')
            ->leftJoin('banklist', 'accounts.bankid', '=', 'banklist.id')
            ->where('prd.idpayrun', $run->id)
            ->where('vad.unit_id', $departmentId)
            ->select(
                'prd.id',
                'vad.empid',
                'vad.fullname',
                'vad.position',
                'prd.basic_pay',
                'prd.ot_pay',
                // Allowances = night diff + holiday pay + leave pay + adjustments
                DB::raw('(prd.night_diff_pay + prd.holiday_pay + prd.leave_pay + prd.adjustments) as allowances'),
                'prd.gross_pay',
                'prd.sss_ee',
                'prd.philhealth_ee',
                'prd.pagibig_ee',
                'prd.withholding_tax as tax_wh',
                // Other deductions = loans + other_deductions + late + undertime + absent
                DB::raw('(prd.loans + prd.other_deductions + prd.late_deduction + prd.undertime_deduction + prd.absent_deduction) as other_deductions'),
                'prd.total_deductions',
                'prd.net_pay',
                'banklist.bank as bank_name',
                'accounts.bank_account as account_no'
            )
            ->orderBy('vad.fullname', 'asc')
            ->get();

        // 4. Optional search filter
        $search = strtolower(trim((string) ($params['search'] ?? '')));

        return $rows
            ->filter(function ($row) use ($search) {
                if ($search === '') {
                    return true;
                }
                return str_contains(strtolower((string) $row->fullname), $search)
                    || str_contains(strtolower((string) $row->empid), $search)
                    || str_contains(strtolower((string) $row->position), $search);
            })
            ->map(function ($row) {
                $hasBankAccount = !empty($row->bank_name) && !empty($row->account_no);

                return [
                    'id'               => $row->id,
                    'empid'            => $row->empid,
                    'full_name'        => $row->fullname,
                    'profile_img'      => null,
                    'position'         => $row->position ?? 'N/A',
                    'basic_pay'        => round((float) $row->basic_pay, 2),
                    'ot_pay'           => round((float) $row->ot_pay, 2),
                    'allowances'       => round((float) $row->allowances, 2),
                    'gross_pay'        => round((float) $row->gross_pay, 2),
                    'sss_ee'           => round((float) $row->sss_ee, 2),
                    'philhealth_ee'    => round((float) $row->philhealth_ee, 2),
                    'pagibig_ee'       => round((float) $row->pagibig_ee, 2),
                    'tax_wh'           => round((float) $row->tax_wh, 2),
                    'other_deductions' => round((float) $row->other_deductions, 2),
                    'total_deductions' => round((float) $row->total_deductions, 2),
                    'net_pay'          => round((float) $row->net_pay, 2),
                    'payout_method'    => $hasBankAccount ? 'Bank Transfer' : 'Cash',
                    'bank_name'        => $row->bank_name ?? null,
                    'account_no'       => $row->account_no ?? null,
                ];
            })
            ->values()
            ->all();
    }
}
