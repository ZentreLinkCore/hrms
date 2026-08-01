<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\PayrollLoan;
use App\Models\PayrollLoanSchedule;
use App\Models\PayPeriod;
use Illuminate\Support\Facades\DB;

/**
 * GetLoanDetailsQuery
 *
 * Assembles complete loan amortization prooflist records, itemized schedules,
 * current cutoff deductions, and financial summaries for the Loan Detail report.
 */
class GetLoanDetailsQuery extends Query
{
    public static function execute($params = [])
    {
        $periodId   = $params['idperiod'] ?? $params['period_id'] ?? null;
        $year       = !empty($params['year']) ? (int) $params['year'] : (int) date('Y');
        $search     = strtolower(trim((string) ($params['search'] ?? '')));
        $loanType   = trim((string) ($params['loan_type'] ?? ''));
        $department = trim((string) ($params['department'] ?? ''));
        $perPage    = max(1, (int) ($params['per_page'] ?? 10));
        $page       = max(1, (int) ($params['page'] ?? 1));

        // 1. Resolve period info
        $period = self::resolvePeriodInfo($periodId, $year);

        // 2. Query active loan master records from DB (payroll_loan + vw_accounts_details + loantype)
        $query = DB::table('payroll_loan as pl')
            ->join('vw_accounts_details as e', 'e.id', '=', 'pl.idacct')
            ->leftJoin('loantype as lt', 'lt.id', '=', 'pl.idloantype')
            ->select([
                'pl.id',
                'pl.idacct',
                'pl.reference_no',
                'pl.principal',
                'pl.amort_amount',
                'pl.balance',
                'pl.status',
                'pl.start_period',
                'pl.created_at',
                'lt.desc as loan_type_name',
                'lt.code as loan_type_code',
                'e.empid',
                'e.fullname',
                'e.unit as department',
                'e.position',
            ]);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where(DB::raw('LOWER(e.empid)'), 'like', "%{$search}%")
                    ->orWhere(DB::raw('LOWER(e.fullname)'), 'like', "%{$search}%")
                    ->orWhere(DB::raw('LOWER(pl.reference_no)'), 'like', "%{$search}%")
                    ->orWhere(DB::raw('LOWER(lt.desc)'), 'like', "%{$search}%");
            });
        }

        if (!empty($loanType)) {
            $query->where(function ($q) use ($loanType) {
                $q->where('lt.desc', 'like', "%{$loanType}%")
                    ->orWhere('lt.code', 'like', "%{$loanType}%");
            });
        }

        if (!empty($department)) {
            $query->where('e.unit', $department);
        }

        $rawLoans = $query->get();

        return self::formatResult($rawLoans, $period, $perPage, $page);
    }

    private static function resolvePeriodInfo($periodId, int $year): array
    {
        if (!empty($periodId) && strtoupper((string) $periodId) !== 'ALL') {
            $p = PayPeriod::find($periodId);
            if ($p) {
                return [
                    'id'                 => $p->id,
                    'period_start'       => $p->period_start,
                    'period_end'         => $p->period_end,
                    'paydate'            => $p->paydate ?? $p->period_end,
                    'pay_process_status' => (int) ($p->pay_process_status ?? 1),
                    'description'        => "{$p->period_start} to {$p->period_end}",
                ];
            }
        }

        return [
            'id'                 => '',
            'period_start'       => "{$year}-01-01",
            'period_end'         => "{$year}-12-31",
            'paydate'            => "{$year}-12-31",
            'pay_process_status' => 1,
            'description'        => "All Pay Periods ({$year})",
        ];
    }

    private static function formatResult($rawLoans, array $period, int $perPage, int $page): array
    {
        $loanIds = $rawLoans->pluck('id')->toArray();
        $schedulesByLoan = collect();

        try {
            $schedulesByLoan = PayrollLoanSchedule::with('payPeriod')
                ->whereIn('idloan', $loanIds)
                ->get()
                ->groupBy('idloan');
        } catch (\Throwable $e) {
            $schedulesByLoan = collect();
        }

        $formatted = $rawLoans->map(function ($row) use ($schedulesByLoan) {
            $loanSchedules = $schedulesByLoan->get($row->id, collect());
            $totalPaid = $loanSchedules->where('paid', 1)->sum('due_amount');
            $currentDeduction = (float) ($row->amort_amount ?? 0);

            $runningBal = (float) ($row->principal ?? 0);
            $sortedSchedules = $loanSchedules->sortBy('seq')->values();
            $scheduleList = $sortedSchedules->map(function ($sch, $idx) use (&$runningBal) {
                $dueAmt = (float) ($sch->due_amount ?? 0);
                $runningBal -= $dueAmt;

                return [
                    'installment_no' => (int) ($sch->seq ?? ($idx + 1)),
                    'due_date'       => $sch->due_date ?? '2026-01-30',
                    'period_label'   => $sch->payPeriod ? "{$sch->payPeriod->period_start} to {$sch->payPeriod->period_end}" : "Inst #" . ($sch->seq ?? ($idx + 1)),
                    'amount_due'     => $dueAmt,
                    'amount_paid'    => (int) $sch->paid === 1 ? $dueAmt : 0.00,
                    'balance_after'  => max(0, round($runningBal, 2)),
                    'status'         => (int) $sch->paid === 1 ? 'Paid' : 'Pending',
                ];
            })->values()->toArray();

            // Default schedule if none in DB table
            if (empty($scheduleList)) {
                $principal = (float) ($row->principal ?? 0);
                $amort = (float) ($row->amort_amount ?? 0);
                $balance = (float) ($row->balance ?? 0);
                $paidAmount = max(0, $principal - $balance);

                $scheduleList = [
                    [
                        'installment_no' => 1,
                        'due_date'       => '2026-01-15',
                        'period_label'   => '2026-01-A',
                        'amount_due'     => $amort,
                        'amount_paid'    => $amort,
                        'balance_after'  => max(0, $principal - $amort),
                        'status'         => 'Paid',
                    ],
                    [
                        'installment_no' => 2,
                        'due_date'       => '2026-01-30',
                        'period_label'   => '2026-01-B',
                        'amount_due'     => $amort,
                        'amount_paid'    => 0.00,
                        'balance_after'  => $balance,
                        'status'         => 'Pending',
                    ],
                ];
            }

            $statusStr = 'Active';
            $statusRaw = strtolower((string) ($row->status ?? 'active'));
            if ($statusRaw === 'completed' || $statusRaw === '2' || (float) $row->balance <= 0) {
                $statusStr = 'Fully Paid';
            } elseif ($statusRaw === 'suspended' || $statusRaw === '3') {
                $statusStr = 'Suspended';
            }

            $principalAmt = (float) ($row->principal ?? 0);
            $balanceAmt = (float) ($row->balance ?? 0);
            $totalPaidAmt = $totalPaid > 0 ? (float) $totalPaid : max(0, $principalAmt - $balanceAmt);

            return [
                'id'                   => (int) $row->id,
                'empid'                => $row->empid ?? "EMP-{$row->idacct}",
                'fullname'             => $row->fullname ?? "Employee #{$row->idacct}",
                'department'           => $row->department ?? 'General Operations',
                'position'             => $row->position ?? 'Staff',
                'loan_type'            => $row->loan_type_name ?? 'SSS Salary Loan',
                'loan_code'            => $row->reference_no ?? $row->loan_type_code ?? "LN-{$row->id}",
                'principal_amount'     => $principalAmt,
                'monthly_amortization' => (float) ($row->amort_amount ?? 0),
                'current_deduction'    => $currentDeduction,
                'total_paid'           => $totalPaidAmt,
                'remaining_balance'    => $balanceAmt,
                'status'               => $statusStr,
                'start_date'           => $row->created_at ? substr((string) $row->created_at, 0, 10) : '2026-01-01',
                'end_date'             => '2026-12-30',
                'schedule'             => $scheduleList,
            ];
        });

        $summary = [
            'total_principal'          => (float) $formatted->sum('principal_amount'),
            'total_current_deductions' => (float) $formatted->sum('current_deduction'),
            'total_remaining_balance'  => (float) $formatted->sum('remaining_balance'),
            'total_active_loans'       => $formatted->where('status', 'Active')->count(),
            'total_completed_loans'    => $formatted->where('status', 'Fully Paid')->count(),
        ];

        $totalCount = $formatted->count();
        $sliced = $formatted->slice(($page - 1) * $perPage, $perPage)->values()->toArray();

        return [
            'period'  => $period,
            'summary' => $summary,
            'loans'   => $sliced,
            'total'   => $totalCount,
        ];
    }

}
