<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\PayPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunDetail;
use App\Models\ProcessingCheckpoint;
use App\Models\Account;
use App\Models\PayrollEntryBatch;
use App\Models\PayrollLoan;
use App\Models\TransLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class GetPayrollDashboardQuery extends Query
{
    public static function execute($params = [])
    {
        // 1. Current Active Pay Period (Unprocessed Cutoff: status = 0 or pay_process_status = 0, ORDER BY id ASC LIMIT 1)
        $activePeriod = PayPeriod::where(function ($q) {
                $q->where('pay_process_status', 0)
                  ->orWhere('status', 0);
            })
            ->orderBy('id', 'asc')
            ->first();

        if (!$activePeriod) {
            $activePeriod = PayPeriod::where('pay_process_status', '!=', 3)
                ->orderBy('id', 'asc')
                ->first();
        }

        if (!$activePeriod) {
            $activePeriod = PayPeriod::orderBy('id', 'desc')->first();
        }

        $activePeriodSummary = null;
        if ($activePeriod) {
            $statusStr = 'not_started';
            $statusLabel = 'Draft / Pending';

            if ($activePeriod->pay_process_status == 3) {
                $statusStr = 'closed';
                $statusLabel = 'Closed & Locked';
            } elseif ($activePeriod->pay_process_status == 2) {
                $statusStr = 'calculated';
                $statusLabel = 'Calculation Complete';
            } elseif ($activePeriod->pay_process_status == 1) {
                $statusStr = 'in_progress';
                $statusLabel = 'In Progress (Calculating)';
            } else {
                $statusStr = 'not_started';
                if (!isset($activePeriod->tk_process_status) || $activePeriod->tk_process_status == 0) {
                    $statusLabel = 'Draft / Pending Process Timekeeping';
                } elseif ($activePeriod->tk_process_status == 2) {
                    $statusLabel = 'Ready for Payroll';
                } else {
                    $statusLabel = 'Draft / Pending Process Timekeeping';
                }
            }

            $periodFormatted = 'Active Period';
            if ($activePeriod->period_start && $activePeriod->period_end) {
                $periodFormatted = Carbon::parse($activePeriod->period_start)->format('M d') . ' – ' . Carbon::parse($activePeriod->period_end)->format('M d, Y');
            } elseif (!empty($activePeriod->period) && !is_numeric($activePeriod->period)) {
                $periodFormatted = (string) $activePeriod->period;
            } elseif ($activePeriod->period_start) {
                $periodFormatted = Carbon::parse($activePeriod->period_start)->format('M d, Y');
            } else {
                $periodFormatted = 'Period #' . $activePeriod->id;
            }

            $activePeriodSummary = [
                'id' => (int) $activePeriod->id,
                'period' => $periodFormatted,
                'periodStart' => (string) ($activePeriod->period_start ?? ''),
                'periodEnd' => (string) ($activePeriod->period_end ?? ''),
                'payDate' => (string) ($activePeriod->paydate ? Carbon::parse($activePeriod->paydate)->format('M d, Y') : ''),
                'status' => $statusStr,
                'statusLabel' => $statusLabel,
            ];
        }

        // 2. Active Processing Checkpoint
        $checkpoint = ProcessingCheckpoint::where('status', 'in_progress')
            ->orderBy('updated_at', 'desc')
            ->first();

        $checkpointSummary = [
            'hasActiveCheckpoint' => false,
            'taskType' => '',
            'scopeKey' => '',
            'progressPct' => 0,
            'processedCount' => 0,
            'totalRecords' => 0,
            'lastHeartbeatAt' => '',
        ];

        if ($checkpoint) {
            $checkpointSummary = [
                'hasActiveCheckpoint' => true,
                'taskType' => (string) $checkpoint->task_type,
                'scopeKey' => (string) $checkpoint->scope_key,
                'progressPct' => (int) $checkpoint->progress_pct,
                'processedCount' => (int) $checkpoint->processed_count,
                'totalRecords' => (int) $checkpoint->total_records,
                'lastHeartbeatAt' => (string) ($checkpoint->last_heartbeat_at ?? $checkpoint->updated_at ?? ''),
            ];
        }

        // 3. Historical Processed Run Data (Most Recent Completed Run)
        $latestRun = PayrollRun::orderBy('id', 'desc')->first();

        $employeesProcessed = 0;
        $currentPeriodGross = 0;
        $currentPeriodNet = 0;

        if ($latestRun) {
            $employeesProcessed = (int) ($latestRun->headcount ?: PayrollRunDetail::where('idpayrun', $latestRun->id)->count());
            $currentPeriodGross = (float) $latestRun->total_gross;
            $currentPeriodNet = (float) $latestRun->total_net;
        } elseif ($checkpointSummary['hasActiveCheckpoint']) {
            $employeesProcessed = $checkpointSummary['processedCount'];
        }

        $totalActiveEmployees = Account::where('status', 1)->count();

        // 4. Pending Batches & Loan Approvals
        $pendingBatchesCount = 0;
        if (class_exists(PayrollEntryBatch::class)) {
            $pendingBatchesCount = PayrollEntryBatch::where('status', 0)->count();
        }

        $pendingLoansCount = 0;
        if (class_exists(PayrollLoan::class)) {
            $pendingLoansCount = PayrollLoan::where('status', 0)->count();
        }

        // Missing Statutory ID requirements count
        $missingRequirementsCount = Account::where('status', 1)
            ->where(function ($q) {
                $q->whereNull('tin')->orWhere('tin', '')
                  ->orWhereNull('sss')->orWhere('sss', '')
                  ->orWhereNull('philhealth')->orWhere('philhealth', '')
                  ->orWhereNull('pag_ibig')->orWhere('pag_ibig', '');
            })
            ->count();

        // Negative Net Pay exceptions count in latest run
        $negativePayExceptionsCount = 0;
        if ($latestRun) {
            $negativePayExceptionsCount = PayrollRunDetail::where('idpayrun', $latestRun->id)
                ->where('net_pay', '<', 0)
                ->count();
        }

        // Current Month Totals from Payroll Runs
        $now = Carbon::now();
        $monthlyRuns = PayrollRun::whereYear('processed_at', $now->year)
            ->whereMonth('processed_at', $now->month)
            ->get();

        $monthlyTotalNet = (float) $monthlyRuns->sum('total_net');
        $payrollRunsThisMonth = $monthlyRuns->count();

        // Fallback to latest run total net if no runs logged in current calendar month
        if ($monthlyTotalNet == 0 && $latestRun) {
            $monthlyTotalNet = (float) $latestRun->total_net;
            $payrollRunsThisMonth = 1;
        }

        // Cost change MoM
        $prevMonth = Carbon::now()->subMonth();
        $prevMonthGross = (float) PayrollRun::whereYear('processed_at', $prevMonth->year)
            ->whereMonth('processed_at', $prevMonth->month)
            ->sum('total_gross');

        $currMonthGross = (float) $monthlyRuns->sum('total_gross');
        $costChangeMoM = 0;
        if ($prevMonthGross > 0) {
            $costChangeMoM = round((($currMonthGross - $prevMonthGross) / $prevMonthGross) * 100, 1);
        }

        $metrics = [
            'totalActiveEmployees' => $totalActiveEmployees,
            'employeesProcessed' => $employeesProcessed,
            'pendingBatchesCount' => $pendingBatchesCount,
            'pendingLoansCount' => $pendingLoansCount,
            'missingRequirementsCount' => $missingRequirementsCount,
            'negativePayExceptionsCount' => $negativePayExceptionsCount,
            'currentPeriodGross' => $currentPeriodGross,
            'currentPeriodNet' => $currentPeriodNet,
            'monthlyTotalNet' => $monthlyTotalNet,
            'payrollRunsThisMonth' => $payrollRunsThisMonth,
            'costChangeMoM' => $costChangeMoM,
        ];

        // 5. Cost Trends (Last Processed Payroll Runs)
        $costTrends = [];
        $recentRuns = PayrollRun::with('payPeriod')
            ->orderBy('id', 'desc')
            ->take(7)
            ->get()
            ->reverse();

        if ($recentRuns->isNotEmpty()) {
            foreach ($recentRuns as $run) {
                $p = $run->payPeriod;
                if ($p && $p->period_start && $p->period_end) {
                    $monthLabel = Carbon::parse($p->period_start)->format('M d') . '–' . Carbon::parse($p->period_end)->format('d');
                } elseif ($p && $p->period_start) {
                    $monthLabel = Carbon::parse($p->period_start)->format('M d');
                } elseif ($run->processed_at) {
                    $monthLabel = Carbon::parse($run->processed_at)->format('M d');
                } else {
                    $monthLabel = 'Run #' . $run->id;
                }

                $costTrends[] = [
                    'month' => $monthLabel,
                    'grossAmount' => (float) $run->total_gross,
                    'netAmount' => (float) $run->total_net,
                ];
            }
        }

        // 6. Department Distribution (using vw_accounts_details view)
        $departmentDistribution = [];
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('vw_accounts_details')) {
                $deptCounts = DB::table('vw_accounts_details')
                    ->select('unit as department_name', DB::raw('count(*) as emp_count'))
                    ->whereNotNull('unit')
                    ->where('unit', '!=', '')
                    ->groupBy('unit')
                    ->get();

                $totalEmp = max(1, $totalActiveEmployees);
                if ($deptCounts->isNotEmpty()) {
                    foreach ($deptCounts as $dc) {
                        $pct = round(($dc->emp_count / $totalEmp) * 100, 1);
                        $grossEst = round(($metrics['currentPeriodGross'] * ($pct / 100)), 2);
                        $departmentDistribution[] = [
                            'departmentName' => (string) $dc->department_name,
                            'employeeCount' => (int) $dc->emp_count,
                            'totalGross' => $grossEst,
                            'percentage' => $pct,
                        ];
                    }
                }
            }
        } catch (\Throwable $e) {
            $departmentDistribution = [];
        }

        // 7. Upcoming Calendar Events (derived from Active Pay Period dates)
        $baseDateObj = $activePeriod && $activePeriod->period_start ? Carbon::parse($activePeriod->period_start) : Carbon::now();
        $periodEndObj = $activePeriod && $activePeriod->period_end ? Carbon::parse($activePeriod->period_end) : $baseDateObj->copy()->addDays(14);
        $paydateObj = $activePeriod && $activePeriod->paydate ? Carbon::parse($activePeriod->paydate) : $periodEndObj->copy()->addDays(5);

        $birDeadline = $baseDateObj->copy()->startOfMonth()->addDays(17);
        $sssDeadline = $baseDateObj->copy()->startOfMonth()->addDays(24);
        $phicDeadline = $baseDateObj->copy()->startOfMonth()->addDays(24);

        $upcomingEvents = [
            [
                'id' => '1',
                'title' => 'Timekeeping Cutoff',
                'date' => $periodEndObj->format('M d, Y'),
                'category' => 'cutoff',
                'isUrgent' => false,
                'daysRemaining' => max(0, Carbon::now()->diffInDays($periodEndObj, false)),
            ],
            [
                'id' => '2',
                'title' => 'BIR Form 1601-C Tax Remittance',
                'date' => $birDeadline->format('M d, Y'),
                'category' => 'government',
                'isUrgent' => true,
                'daysRemaining' => max(0, Carbon::now()->diffInDays($birDeadline, false)),
            ],
            [
                'id' => '3',
                'title' => 'Salary Disbursement / Pay Date',
                'date' => $paydateObj->format('M d, Y'),
                'category' => 'pay_date',
                'isUrgent' => false,
                'daysRemaining' => max(0, Carbon::now()->diffInDays($paydateObj, false)),
            ],
            [
                'id' => '4',
                'title' => 'SSS Monthly Contribution Filing',
                'date' => $sssDeadline->format('M d, Y'),
                'category' => 'government',
                'isUrgent' => false,
                'daysRemaining' => max(0, Carbon::now()->diffInDays($sssDeadline, false)),
            ],
            [
                'id' => '5',
                'title' => 'PhilHealth Monthly Contribution Filing',
                'date' => $phicDeadline->format('M d, Y'),
                'category' => 'government',
                'isUrgent' => false,
                'daysRemaining' => max(0, Carbon::now()->diffInDays($phicDeadline, false)),
            ],
        ];

        // 8. Recent Activities Stream
        $recentActivities = [];
        $logs = TransLog::where('module', 'LIKE', '%Payroll%')
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        if ($logs->isNotEmpty()) {
            foreach ($logs as $log) {
                $userObj = Account::find($log->createdby);
                $userName = $userObj ? (trim(($userObj->fname ?? '') . ' ' . ($userObj->lname ?? ''))) : 'Payroll User';
                $userRole = $userObj ? ($userObj->position ? $userObj->position->title : 'Payroll Staff') : 'Administrator';

                $cat = 'payroll';
                $icon = 'play-circle';
                $col = 'sky';

                if (str_contains(strtolower($log->action), 'batch') || str_contains(strtolower($log->action), 'upload')) {
                    $cat = 'entry';
                    $icon = 'upload';
                    $col = 'emerald';
                } elseif (str_contains(strtolower($log->action), 'export') || str_contains(strtolower($log->action), 'report')) {
                    $cat = 'report';
                    $icon = 'file-text';
                    $col = 'cyan';
                } elseif (str_contains(strtolower($log->action), 'exception') || str_contains(strtolower($log->action), 'alert')) {
                    $cat = 'system';
                    $icon = 'alert-triangle';
                    $col = 'amber';
                }

                $recentActivities[] = [
                    'id' => (int) $log->id,
                    'action' => (string) $log->action,
                    'description' => (string) ($log->newvalue['description'] ?? $log->action),
                    'userName' => $userName,
                    'userRole' => $userRole,
                    'timeAgo' => Carbon::parse($log->created_at)->diffForHumans(),
                    'category' => $cat,
                    'icon' => $icon,
                    'color' => $col,
                ];
            }
        }

        return [
            'activePeriod' => $activePeriodSummary,
            'checkpoint' => $checkpointSummary,
            'metrics' => $metrics,
            'costTrends' => $costTrends,
            'departmentDistribution' => $departmentDistribution,
            'upcomingEvents' => $upcomingEvents,
            'recentActivities' => $recentActivities,
            'lastUpdated' => Carbon::now()->toIso8601String(),
        ];
    }
}
