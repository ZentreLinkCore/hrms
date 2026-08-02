<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\TimesheetSummary;
use App\Models\TimesheetSummaryLeave;
use App\Models\PayPeriod;
use App\Models\PayrollEntry;
use App\Models\PayrollRun;
use App\Models\PayrollRunDetail;
use App\Models\SalaryHistory;
use App\Queries\PayPeriod\HandlePayPeriodQuery;
use App\Support\PayrollPolicy;
use App\Handlers\HandleGlobal;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class GetPayrollProcessingRosterQuery extends Query
{
    public static function execute($params = [])
    {
        // Filter dropdown sources — always the full master lists (Units / employee
        // statuses), independent of the pay group scope or which employees end up
        // rostered. Otherwise Department/Type would silently shrink to whatever is
        // present in the currently selected pay group instead of listing everything.
        $departments = collect(HandleGlobal::getFilterUnits())->pluck('text')->filter()->values()->all();
        $employeeTypes = collect(HandleGlobal::getFilterEmployeeStatus())->pluck('text')->filter()->values()->all();

        // 1. Resolve payroll period
        $cutoff_period = HandlePayPeriodQuery::handlePeriod($params);
        if ($cutoff_period instanceof \Illuminate\Http\JsonResponse || !$cutoff_period || empty($cutoff_period['id'])) {
            return [
                'period' => [
                    'id' => 0,
                    'period_start' => $params['from'] ?? '',
                    'period_end' => $params['to'] ?? '',
                    'pay_process_status' => 0
                ],
                'gates' => ['tk_closed' => false, 'pay_processed' => false],
                'pay_groups' => HandleGlobal::getFilterPayGroup(),
                'departments' => $departments,
                'employee_types' => $employeeTypes,
                'employees' => [],
                'count' => 0
            ];
        }

        $periodId = $cutoff_period['id'];

        // Retrieve actual database columns for gating
        $payPeriod = PayPeriod::find($periodId);
        $tk_closed = $payPeriod && (int) $payPeriod->tk_process_status === 1;
        $pay_processed = $payPeriod && (int) $payPeriod->status === 1;

        // Pay group dropdown is sourced from the paygroup master table (all active
        // groups, flags=1) — independent of who's currently rostered — so every
        // configured group is selectable even if it has zero employees this cutoff.
        $payGroups = HandleGlobal::getFilterPayGroup();

        // If timekeeping is not closed, hide roster details to protect integrity
        if (!$tk_closed) {
            return [
                'period' => $cutoff_period,
                'gates' => ['tk_closed' => false, 'pay_processed' => $pay_processed],
                'pay_groups' => $payGroups,
                'departments' => $departments,
                'employee_types' => $employeeTypes,
                'employees' => [],
                'count' => 0
            ];
        }

        // Payroll runs are dispatched one pay group at a time. Building the full
        // roster (timesheets, accountjobs, payroll_run joins, per-employee breakdown)
        // is expensive across the whole company, so it only runs once a group is
        // chosen — until then, return metadata + the pay group list only.
        $idpaygrp = $params['idpaygrp'] ?? null;
        if ($idpaygrp === null || $idpaygrp === '') {
            $isSeparateModeOnly = PayrollPolicy::get('retro_pay_mode', 'separate') !== 'merged';
            return [
                'period' => $cutoff_period,
                'gates' => ['tk_closed' => $tk_closed, 'pay_processed' => $pay_processed],
                'is_separate_mode' => $isSeparateModeOnly,
                'retro_pay_mode' => $isSeparateModeOnly ? 'separate' : 'merged',
                'pay_groups' => $payGroups,
                'departments' => $departments,
                'employee_types' => $employeeTypes,
                'employees' => [],
                'count' => 0
            ];
        }

        // 2. Fetch active employees scoped to the requested pay group
        $activeEmployees = AccountDetailVW::leftJoin('employee_status', 'vw_accounts_details.emptype_id', '=', 'employee_status.id')
            ->leftJoin('paygroup', 'vw_accounts_details.idpaygrp', '=', 'paygroup.id')
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.position',
                'vw_accounts_details.unit',
                'vw_accounts_details.status',
                'vw_accounts_details.idpaygrp',
                'employee_status.type as employee_type',
                'paygroup.group as paygroup'
            )
            ->where('vw_accounts_details.status', 1)
            ->where('vw_accounts_details.idpaygrp', $idpaygrp)
            ->get();

        $employeeIds = $activeEmployees->pluck('id')->toArray();

        // 3. Fetch timesheet summaries
        $summaries = TimesheetSummary::where('idpayperiod', $periodId)
            ->whereIn('idacct', $employeeIds)
            ->get()
            ->keyBy('idacct');

        // 4. Fetch timesheet leaves breakdown
        $leaveBreakdownRows = TimesheetSummaryLeave::where('idpayperiod', $periodId)
            ->whereIn('idacct', $employeeIds)
            ->get()
            ->groupBy('idacct');

        // Fetch live fallback for leaves if needed
        $liveLeaveFallback = DB::table('app_leave')
            ->join('leaves', 'app_leave.idleave', '=', 'leaves.id')
            ->select(
                'app_leave.idacct',
                'app_leave.idleave',
                'leaves.alias as leave_alias',
                'leaves.type as leave_type',
                DB::raw('SUM(app_leave.days) as days')
            )
            ->whereBetween('app_leave.date', [
                $cutoff_period['period_start'],
                $cutoff_period['period_end']
            ])
            ->where('app_leave.status', 1)
            ->whereIn('app_leave.idacct', $employeeIds)
            ->groupBy('app_leave.idacct', 'app_leave.idleave', 'leaves.alias', 'leaves.type')
            ->get()
            ->groupBy('idacct');

        // 5. Fetch accountjobs (for salary rates and divisor)
        $accountJobs = DB::table('accountjob')
            ->whereIn('idacct', $employeeIds)
            ->get()
            ->keyBy('idacct');

        // 6. Fetch payroll runs and details
        $run = PayrollRun::where('idpayperiod', $periodId)
            ->where('cycle', 'regular')
            ->first();

        $runDetails = collect();
        if ($run) {
            $runDetails = PayrollRunDetail::where('idpayrun', $run->id)
                ->whereIn('idacct', $employeeIds)
                ->get()
                ->keyBy('idacct');
        }

        // Fetch retro cycle run to check if retro adjustments have been processed
        $isSeparateMode = PayrollPolicy::get('retro_pay_mode', 'separate') !== 'merged';
        $retroRun = PayrollRun::where('idpayperiod', $periodId)
            ->where('cycle', 'retro')
            ->first();
        $retroRunDetails = collect();
        if ($retroRun) {
            $retroRunDetails = PayrollRunDetail::where('idpayrun', $retroRun->id)
                ->whereIn('idacct', $employeeIds)
                ->get()
                ->keyBy('idacct');
        }

        $periodStart = $payPeriod->period_start ?? '';
        $periodEnd = $payPeriod->period_end ?? '';
        $salaryHistories = SalaryHistory::whereIn('idacct', $employeeIds)
            ->where('status', 1)
            ->get()
            ->groupBy('idacct');


        $specialEntriesByAcct = collect();
        if (Schema::hasTable('payroll_entry')) {
            $specialEntriesByAcct = PayrollEntry::where('idpayperiod', $periodId)
                ->whereIn('idacct', $employeeIds)
                ->whereIn('status', [1, 2]) // 1=Posted, 2=Processed (include both for reprocess)
                ->get()
                ->groupBy('idacct');
        }

        $list = [];
        foreach ($activeEmployees as $employee) {
            $summary = $summaries->get($employee->id);
            $job = $accountJobs->get($employee->id);
            $detail = $runDetails->get($employee->id);

            $hasSummary = !empty($summary);
            $hasJob = !empty($job) && !empty($job->salary);

            // Check if employee has pending retro adjustments in separate mode
            $hasPendingRetro = false;
            if ($isSeparateMode) {
                $retroProcessed = $retroRunDetails->has($employee->id) || ($detail && (float)($detail->retro ?? 0) > 0);
                if (!$retroProcessed) {
                    $empHistories = $salaryHistories->get($employee->id, collect());
                    $hasMidRaise = $empHistories->contains(fn($h) => $h->effective_date > $periodStart && $h->effective_date <= $periodEnd);
                    if ($hasMidRaise) {
                        $hasPendingRetro = true;
                    }
                }
            }

            // Attandance Hours Mapping
            $reg_hrs = $hasSummary ? (float) $summary->reg_hrs : 0.0;
            $worked_hrs = $hasSummary ? (float) $summary->worked_hrs : 0.0;
            $ot_hrs = $hasSummary ? (float) $summary->ot_hrs : 0.0;
            $late_hrs = $hasSummary ? (float) $summary->late_hrs : 0.0;
            $ut_hrs = $hasSummary ? (float) $summary->ut_hrs : 0.0;
            $leaves_count = $hasSummary ? (float) $summary->leaves : 0.0;
            $absents = $hasSummary ? (float) $summary->absents : 0.0;

            // Salary Mapping
            $salary = $hasJob ? (float) $job->salary : null;
            $daysMonth = $hasJob && !empty($job->daysmonth) ? (float) $job->daysmonth : 26.0833;
            $daily_rate = $salary ? round($salary / $daysMonth, 4) : null;
            $hourly_rate = $daily_rate ? round($daily_rate / 8, 4) : null;

            // Build leave breakdown
            $empLeaveRows = $leaveBreakdownRows->get($employee->id, collect());
            $leaveBreakdown = $empLeaveRows->map(function ($row) {
                return [
                    'idleave'      => $row->idleave,
                    'leave_alias'  => $row->leave_alias,
                    'leave_type'   => $row->leave_type,
                    'days'         => (float) $row->days,
                    'is_carryover' => (int) $row->is_carryover,
                ];
            })->values()->toArray();

            if (empty($leaveBreakdown) && $leaves_count > 0 && $hasSummary) {
                $leaveBreakdown = ($liveLeaveFallback->get($employee->id, collect()))
                    ->map(fn($r) => [
                        'idleave'      => $r->idleave,
                        'leave_alias'  => $r->leave_alias,
                        'leave_type'   => $r->leave_type,
                        'days'         => (float) $r->days,
                        'is_carryover' => 0,
                    ])
                    ->values()
                    ->toArray();
            }

            // Derive Status badge
            if ($pay_processed) {
                $payroll_status = 'Closed';
            } elseif (!$hasSummary) {
                $payroll_status = 'No Timesheet';
            } elseif (!$hasJob) {
                $payroll_status = 'No Rate';
            } elseif ($detail) {
                $payroll_status = $hasPendingRetro ? 'Pending Retro' : 'Processed';
            } else {
                $payroll_status = 'Pending';
            }

            // Calculations payload mapping (null when pending)
            $last_processed = null;
            $basic_pay = null;
            $ot_pay = null;
            $night_diff_pay = null;
            $holiday_pay = null;
            $leave_pay = null;
            $adjustments = null;
            $retro = null;
            $gross_pay = null;
            $late_deduction = null;
            $undertime_deduction = null;
            $absent_deduction = null;
            $sss = null;
            $sss_wisp = null;
            $philhealth = null;
            $pagibig = null;
            $withholding_tax = null;
            $loans = null;
            $other_deductions = null;
            $total_deductions = null;
            $net_pay = null;
            $breakdown_json = null;

            if ($detail) {
                $last_processed = $detail->updated_at->format('Y-m-d H:i:s');
                $basic_pay = (float) $detail->basic_pay;
                $ot_pay = (float) $detail->ot_pay;
                $night_diff_pay = (float) $detail->night_diff_pay;
                $holiday_pay = (float) $detail->holiday_pay;
                $leave_pay = (float) $detail->leave_pay;
                $adjustments = (float) $detail->adjustments;
                $retro = (float) $detail->retro;
                $gross_pay = (float) $detail->gross_pay;

                $late_deduction = (float) $detail->late_deduction;
                $undertime_deduction = (float) $detail->undertime_deduction;
                $absent_deduction = (float) $detail->absent_deduction;

                $sss = (float) $detail->sss;
                $sss_wisp = (float) ($detail->sss_wisp ?? 0);
                $philhealth = (float) $detail->philhealth;
                $pagibig = (float) $detail->pagibig;
                $withholding_tax = (float) $detail->withholding_tax;

                $loans = (float) $detail->loans;
                $other_deductions = (float) $detail->other_deductions;

                $retro_tax = $retro > 0 ? floor(($retro * 0.10) * 100) / 100 : 0.00;
                $sumDeductions = round(
                    $late_deduction + $undertime_deduction + $absent_deduction +
                    $sss + $sss_wisp + $philhealth + $pagibig + $withholding_tax + $retro_tax + $loans + $other_deductions,
                    2
                );

                $total_deductions = max((float) $detail->total_deductions, $sumDeductions);
                $net_pay = round($gross_pay - $total_deductions, 2);
                $breakdown_json = $detail->breakdown_json;
            } else {
                // Populate adjustments and breakdown_json preview for pending/unprocessed state
                $empSpecialEntries = $specialEntriesByAcct->get($employee->id, collect());
                $previewAdj = 0.00;
                $previewSpecialDeductions = 0.00;
                $previewSpecialItems = [];

                if ($empSpecialEntries->isNotEmpty()) {
                    foreach ($empSpecialEntries as $se) {
                        $amt = (float) $se->amount;
                        if ($se->kind === 'earning') {
                            $previewAdj += $amt;
                        } else {
                            $previewSpecialDeductions += $amt;
                        }

                        $previewSpecialItems[] = [
                            'id'          => $se->id,
                            'description' => $se->description,
                            'kind'        => $se->kind,
                            'source'      => $se->source,
                            'amount'      => $amt,
                            'taxable'     => (bool) $se->taxable,
                        ];
                    }
                }

                if (!empty($previewSpecialItems)) {
                    $adjustments        = round($previewAdj, 2);
                    $other_deductions   = round($previewSpecialDeductions, 2);
                    $breakdown_json = [
                        'special_items' => $previewSpecialItems,
                        'earnings' => [
                            'adjustments' => round($previewAdj, 2),
                        ],
                        'deductions' => [
                            'other_deductions' => round($previewSpecialDeductions, 2),
                        ],
                    ];
                }
            }

            $entry = [
                'empid'             => $employee->empid,
                'fullname'          => $employee->fullname,
                'position'          => $employee->position ?? 'N/A',
                'unit'              => $employee->unit ?? 'General',
                'employee_type'     => $employee->employee_type ?? 'Regular',
                'status'            => (int) $employee->status,

                // Pay group scope — payroll runs are dispatched per pay group
                'idpaygrp'          => $employee->idpaygrp ? (int) $employee->idpaygrp : null,
                'paygroup'          => $employee->paygroup ?: 'Unassigned',
                
                // Attendance values
                'reg_hrs'           => round($reg_hrs, 2),
                'worked_hrs'        => round($worked_hrs, 2),
                'ot_hrs'            => round($ot_hrs, 2),
                'late_hrs'          => round($late_hrs, 2),
                'ut_hrs'            => round($ut_hrs, 2),
                'leaves'            => round($leaves_count, 2),
                'absents'           => round($absents, 2),
                'leave_breakdown'   => $leaveBreakdown,
                'has_carryover_leaves' => collect($leaveBreakdown)->contains('is_carryover', 1),

                // Rates preview
                'salary'            => $salary,
                'daily_rate'        => $daily_rate ? round($daily_rate, 2) : null,
                'hourly_rate'       => $hourly_rate ? round($hourly_rate, 2) : null,

                // Computed money preview
                'basic_pay'         => $basic_pay,
                'ot_pay'            => $ot_pay,
                'night_diff_pay'    => $night_diff_pay,
                'holiday_pay'       => $holiday_pay,
                'leave_pay'         => $leave_pay,
                'adjustments'       => $adjustments,
                'retro'             => $retro,
                'gross_pay'         => $gross_pay,
                
                'late_deduction'    => $late_deduction,
                'undertime_deduction' => $undertime_deduction,
                'absent_deduction'  => $absent_deduction,
                
                'sss'               => $sss,
                'sss_wisp'          => $sss_wisp,
                'philhealth'        => $philhealth,
                'pagibig'           => $pagibig,
                'withholding_tax'   => $withholding_tax,
                
                'loans'             => $loans,
                'other_deductions'  => $other_deductions,
                'total_deductions'  => $total_deductions,
                
                'net_pay'           => $net_pay,
                'breakdown_json'    => $breakdown_json,

                'payroll_status'    => $payroll_status,
                'has_pending_retro' => $hasPendingRetro,
                'last_processed'    => $last_processed,
                'profile'           => ''
            ];

            // Detailed breakdowns for expansion row
            foreach ([
                'h_sh', 'h_shrd', 'h_lh', 'h_lhrd', 'h_lsh', 'h_lshrd',
                'ot_reg', 'ot_rd', 'ot_sh', 'ot_shrd', 'ot_lh', 'ot_lhrd', 'ot_lsh', 'ot_lshrd',
                'np_npreg', 'np_rd', 'np_sh', 'np_shrd', 'np_lh', 'np_lhrd', 'np_lsh', 'np_lshrd',
                'npot_npot', 'npot_rd', 'npot_sh', 'npot_shrd', 'npot_lh', 'npot_lhrd', 'npot_lsh', 'npot_lshrd'
            ] as $field) {
                $entry[$field] = $hasSummary && !is_null($summary->$field) ? round((float) $summary->$field, 2) : 0.00;
            }

            $list[] = $entry;
        }

        return [
            'period' => $cutoff_period,
            'gates' => ['tk_closed' => $tk_closed, 'pay_processed' => $pay_processed],
            'is_separate_mode' => $isSeparateMode,
            'retro_pay_mode' => $isSeparateMode ? 'separate' : 'merged',
            'pay_groups' => $payGroups,
            'departments' => $departments,
            'employee_types' => $employeeTypes,
            'employees' => $list,
            'count' => count($list)
        ];
    }
}
