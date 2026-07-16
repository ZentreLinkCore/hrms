<?php

namespace App\Domain\Queries\Payroll;

use App\Domain\Queries\Query;
use App\Domain\Queries\hr\GetClearanceAccountabilitiesQuery;
use App\Models\AccountDetailVW;
use App\Models\PayPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunDetail;
use Illuminate\Support\Facades\DB;

class GetFinalPayRosterQuery extends Query
{
    /**
     * Fetch the final-pay payroll roster — no shared period required.
     *
     * Unlike the regular payroll cycle, Final Pay employees each have their
     * own last-working-day cutoff. The roster returns ALL separated employees
     * regardless of period selection. If a specific period is passed (idperiod /
     * from+to), timesheet data is scoped to that period; otherwise each employee's
     * individual final cutoff is resolved from their last_working_day.
     *
     * The payroll_run (cycle='final') is also period-independent: if a specific
     * period is supplied we look for a run on that period; otherwise we load the
     * most recent 'final' run per employee.
     *
     * Response shape mirrors GetPayrollProcessingRosterQuery, adding:
     *   last_day, separation_reason, clearance_status,
     *   last_salary, thirteenth_month_prorated, leave_conversion,
     *   separation_pay, loan_payoff, accountability_deduction.
     *
     * @param array $params { from?, to?, idperiod? }
     */
    public static function execute($params = [])
    {
        // --- 1. Resolve optional shared period -----------------------------------
        // A shared period is optional. When supplied it scopes timesheet lookups
        // and the payroll_run header. When absent we resolve per-employee.
        $sharedPeriodId = null;
        $sharedPeriod   = null;
        $pay_processed  = false;

        // Try explicit idperiod first, then from+to range
        if (!empty($params['idperiod'])) {
            $sharedPeriod = PayPeriod::find($params['idperiod']);
        } elseif (!empty($params['from']) && !empty($params['to'])) {
            $sharedPeriod = PayPeriod::where('period_start', $params['from'])
                ->where('period_end', $params['to'])
                ->first();
        }

        if ($sharedPeriod) {
            $sharedPeriodId = $sharedPeriod->id;
            $pay_processed  = (int) $sharedPeriod->pay_process_status === 1;
        }

        // --- 2. Fetch separated employees ----------------------------------------
        $latestSep = DB::table('employee_separation')
            ->select('idacct', DB::raw('MAX(id) as sep_id'))
            ->whereNull('deleted_at')
            ->groupBy('idacct');

        $separatedEmployees = AccountDetailVW::query()
            ->leftJoin('employee_status', 'vw_accounts_details.emptype_id', '=', 'employee_status.id')
            ->leftJoinSub($latestSep, 'ls', 'ls.idacct', '=', 'vw_accounts_details.id')
            ->leftJoin('employee_separation as sep', 'sep.id', '=', 'ls.sep_id')
            ->leftJoin('tk_final_pay_audits', 'vw_accounts_details.id', '=', 'tk_final_pay_audits.account_id')
            ->where(function ($q) {
                // Employees with an approved/active HR separation record OR a separation_date set
                $q->whereNotNull('vw_accounts_details.separation_date')
                  ->orWhereIn('sep.status', ['Approved', 'For Clearance', 'Cleared', 'Endorsed', 'Completed']);
            })
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.position',
                'vw_accounts_details.unit',
                'vw_accounts_details.status',
                'vw_accounts_details.salary',
                'vw_accounts_details.daysmonth',
                'vw_accounts_details.separation_date',
                'employee_status.type as employee_type',
                // HR separation facts
                'sep.separation_type as separation_reason',
                'sep.last_working_day as last_day',
                'sep.status as separation_status',
                // TK audit / clearance gate
                'tk_final_pay_audits.ready_for_endorsement',
                'tk_final_pay_audits.status as audit_status',
                'tk_final_pay_audits.daily_rate as audit_daily_rate'
            )
            ->get();

        if ($separatedEmployees->isEmpty()) {
            return [
                'period'    => $sharedPeriod
                    ? ['id' => $sharedPeriodId, 'period_start' => $sharedPeriod->period_start, 'period_end' => $sharedPeriod->period_end, 'pay_process_status' => (int)$sharedPeriod->pay_process_status]
                    : null,
                'gates'     => ['tk_closed' => false, 'pay_processed' => false, 'clearance_endorsed' => false],
                'employees' => [],
                'count'     => 0,
            ];
        }

        $employeeDbIds = $separatedEmployees->pluck('id')->toArray();

        // --- 3. Rate data from accountjob ----------------------------------------
        $accountJobs = DB::table('accountjob')
            ->whereIn('idacct', $employeeDbIds)
            ->get()
            ->keyBy('idacct');

        // --- 4. Timesheet summaries -----------------------------------------------
        // If a shared period was provided, fetch it once in bulk.
        // Otherwise, build a map of idacct → last-cutoff period id per employee.
        $summaries = collect();
        if ($sharedPeriodId) {
            $summaries = DB::table('timesheet_summary')
                ->where('idpayperiod', $sharedPeriodId)
                ->whereIn('idacct', $employeeDbIds)
                ->get()
                ->keyBy('idacct');
        } else {
            // Per-employee: find the pay period covering their last working day.
            // We load each employee's most recent timesheet_summary entry.
            $latestSummaries = DB::table('timesheet_summary')
                ->whereIn('idacct', $employeeDbIds)
                ->select('idacct', 'idpayperiod',
                    DB::raw('ROW_NUMBER() OVER (PARTITION BY idacct ORDER BY idpayperiod DESC) as rn'),
                    'reg_hrs', 'worked_hrs', 'ot_hrs', 'late_hrs', 'ut_hrs', 'leaves', 'absents'
                );

            // MySQL-compatible fallback using subquery for most recent timesheet
            $empRows = DB::table('timesheet_summary as ts')
                ->whereIn('ts.idacct', $employeeDbIds)
                ->where('ts.idpayperiod', function ($sub) {
                    $sub->from('timesheet_summary as ts2')
                        ->selectRaw('MAX(ts2.idpayperiod)')
                        ->whereColumn('ts2.idacct', 'ts.idacct');
                })
                ->select('ts.idacct', 'ts.idpayperiod', 'ts.reg_hrs', 'ts.worked_hrs',
                    'ts.ot_hrs', 'ts.late_hrs', 'ts.ut_hrs', 'ts.leaves', 'ts.absents')
                ->get()
                ->keyBy('idacct');

            $summaries = $empRows;
        }

        // --- 5. Final-pay payroll_run + run_detail --------------------------------
        // If a shared period was provided look for a single run; otherwise load
        // the most recent 'final' run for each employee via run_detail.
        $runDetails = collect();
        if ($sharedPeriodId) {
            $run = PayrollRun::where('idpayperiod', $sharedPeriodId)
                ->where('cycle', 'final')
                ->first();

            if ($run) {
                $runDetails = PayrollRunDetail::where('idpayrun', $run->id)
                    ->whereIn('idacct', $employeeDbIds)
                    ->get()
                    ->keyBy('idacct');
            }
        } else {
            // Load most recent final-pay run_detail per employee (across any period)
            $runDetails = PayrollRunDetail::query()
                ->join('payroll_run', 'payroll_run_detail.idpayrun', '=', 'payroll_run.id')
                ->where('payroll_run.cycle', 'final')
                ->whereIn('payroll_run_detail.idacct', $employeeDbIds)
                ->select('payroll_run_detail.*')
                ->orderByDesc('payroll_run_detail.updated_at')
                ->get()
                // Keep only the most recent detail per employee
                ->unique('idacct')
                ->keyBy('idacct');
        }

        // --- 6. TK closed gate: true if at least one endorsed employee exists ------
        // Final Pay doesn't have a single TK-closed gate per period —
        // instead we surface it as "clearance_endorsed" on a per-employee basis.
        // For the banner we report true if ANY employee is endorsed.
        $anyEndorsed = $separatedEmployees->contains(fn ($e) =>
            (bool) ($e->ready_for_endorsement ?? false) ||
            in_array($e->separation_status, ['Cleared', 'Endorsed', 'Completed'], true)
        );

        // --- 7. Build employee list -----------------------------------------------
        $list = [];

        foreach ($separatedEmployees as $employee) {
            $summary = $summaries->get($employee->id);
            $job     = $accountJobs->get($employee->id);
            $detail  = $runDetails->get($employee->id);

            $hasSummary = !empty($summary);
            $hasJob     = !empty($job) && !empty($job->salary);

            // Rate
            $salary    = $hasJob ? (float) $job->salary : (float) ($employee->salary ?? 0);
            $daysMonth = ($hasJob && !empty($job->daysmonth)) ? (float) $job->daysmonth : (float) ($employee->daysmonth ?? 26.0833);
            $daily_rate = $employee->audit_daily_rate
                ? (float) $employee->audit_daily_rate
                : ($salary > 0 && $daysMonth > 0 ? round($salary / $daysMonth, 4) : null);

            // Attendance
            $reg_hrs    = $hasSummary ? (float) $summary->reg_hrs    : 0.0;
            $worked_hrs = $hasSummary ? (float) $summary->worked_hrs : 0.0;
            $ot_hrs     = $hasSummary ? (float) $summary->ot_hrs     : 0.0;
            $late_hrs   = $hasSummary ? (float) $summary->late_hrs   : 0.0;
            $ut_hrs     = $hasSummary ? (float) $summary->ut_hrs     : 0.0;
            $leaves     = $hasSummary ? (float) $summary->leaves     : 0.0;
            $absents    = $hasSummary ? (float) $summary->absents    : 0.0;

            // Clearance status (HR-owned)
            $sepStatus = $employee->separation_status ?? null;
            if (in_array($sepStatus, ['Cleared', 'Endorsed', 'Completed'], true) ||
                (bool) ($employee->ready_for_endorsement ?? false)) {
                $clearance_status = 'Cleared';
            } elseif ($sepStatus === 'For Clearance') {
                $acctCheck = GetClearanceAccountabilitiesQuery::execute(['idacct' => $employee->id]);
                $clearance_status = $acctCheck['total'] > 0 ? 'With Accountability' : 'Pending';
            } else {
                $clearance_status = 'Pending';
            }

            // Payroll status badge
            if ($pay_processed) {
                $payroll_status = 'Closed';
            } elseif (!$daily_rate) {
                $payroll_status = 'No Rate';
            } elseif ($detail) {
                $payroll_status = 'Processed';
            } else {
                $payroll_status = 'Pending';
            }

            // Extract stored values from an existing run_detail (if already processed)
            $last_salary               = $detail ? (float) $detail->last_salary               : null;
            $thirteenth_month_prorated = $detail ? (float) $detail->thirteenth_month_prorated  : null;
            $leave_conversion          = $detail ? (float) $detail->leave_conversion           : null;
            $separation_pay            = $detail ? (float) $detail->separation_pay             : null;
            $loan_payoff               = $detail ? (float) $detail->loan_payoff               : null;
            $accountability_deduction  = $detail ? (float) $detail->accountability_deduction   : null;
            $sss                       = $detail ? (float) $detail->sss                        : null;
            $philhealth                = $detail ? (float) $detail->philhealth                 : null;
            $pagibig                   = $detail ? (float) $detail->pagibig                    : null;
            $withholding_tax           = $detail ? (float) $detail->withholding_tax            : null;
            $total_deductions          = $detail ? (float) $detail->total_deductions           : null;
            $gross_pay                 = $detail ? (float) $detail->gross_pay                  : null;
            $net_pay                   = $detail ? (float) $detail->net_pay                    : null;
            $last_processed            = $detail ? optional($detail->updated_at)->format('Y-m-d H:i:s') : null;
            $breakdown_json            = $detail?->breakdown_json ?? null;

            $list[] = [
                'empid'            => $employee->empid,
                'fullname'         => $employee->fullname,
                'position'         => $employee->position ?? 'N/A',
                'unit'             => $employee->unit ?? 'General',
                'employee_type'    => $employee->employee_type ?? 'Regular',
                'status'           => (int) $employee->status,
                'profile'          => '',

                // Final-pay identity
                'last_day'          => $employee->last_day ?? $employee->separation_date,
                'separation_reason' => $employee->separation_reason ?? 'N/A',
                'clearance_status'  => $clearance_status,

                // Attendance (from final cutoff timesheet)
                'reg_hrs'    => round($reg_hrs, 2),
                'worked_hrs' => round($worked_hrs, 2),
                'ot_hrs'     => round($ot_hrs, 2),
                'late_hrs'   => round($late_hrs, 2),
                'ut_hrs'     => round($ut_hrs, 2),
                'leaves'     => round($leaves, 2),
                'absents'    => round($absents, 2),

                // Rate
                'salary'     => $salary ?: null,
                'daily_rate' => $daily_rate ? round($daily_rate, 2) : null,

                // Final-pay earnings (null = not yet processed)
                'last_salary'               => $last_salary,
                'thirteenth_month_prorated' => $thirteenth_month_prorated,
                'leave_conversion'          => $leave_conversion,
                'separation_pay'            => $separation_pay,

                // Deductions
                'loan_payoff'              => $loan_payoff,
                'accountability_deduction' => $accountability_deduction,
                'sss'                      => $sss,
                'philhealth'               => $philhealth,
                'pagibig'                  => $pagibig,
                'withholding_tax'          => $withholding_tax,
                'total_deductions'         => $total_deductions,

                // Totals
                'gross_pay'      => $gross_pay,
                'net_pay'        => $net_pay,

                'payroll_status' => $payroll_status,
                'last_processed' => $last_processed,
                'breakdown_json' => $breakdown_json,
            ];
        }

        return [
            'period'    => $sharedPeriod
                ? ['id' => $sharedPeriodId, 'period_start' => $sharedPeriod->period_start, 'period_end' => $sharedPeriod->period_end, 'pay_process_status' => (int)$sharedPeriod->pay_process_status]
                : null,
            'gates'     => [
                'tk_closed'          => $anyEndorsed, // proxy: endorsed = TK signed off for this employee
                'pay_processed'      => $pay_processed,
                'clearance_endorsed' => $anyEndorsed,
            ],
            'employees' => $list,
            'count'     => count($list),
        ];
    }
}
