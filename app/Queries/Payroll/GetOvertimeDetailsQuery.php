<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\PayPeriod;
use Illuminate\Support\Facades\DB;

/**
 * GetOvertimeDetailsQuery
 *
 * Assembles the Overtime Details Prooflist for a given pay period.
 * Joins app_overtime (approved OT applications) with vw_accounts_details
 * (employee master) and payroll_run_detail (hourly rate per pay run).
 *
 * Response shape matches the Gate-1 hard-coded contract in overtime_details.api.ts:
 *  { period, summary, records: [OvertimeItem + breakdown], count }
 *
 * GET /api/payroll/payroll-reports/overtime-details
 * Params: idperiod|period_id, year, search, ot_type, department, per_page, page
 */
class GetOvertimeDetailsQuery extends Query
{
    public static function execute($params = []): array
    {
        $periodId   = $params['idperiod']   ?? $params['period_id']   ?? null;
        $year       = !empty($params['year']) ? (int) $params['year'] : (int) date('Y');
        $search     = strtolower(trim((string) ($params['search']     ?? '')));
        $otType     = trim((string) ($params['ot_type']     ?? ''));
        $department = trim((string) ($params['department']  ?? ''));
        $perPage    = max(1, (int) ($params['per_page'] ?? 10));
        $page       = max(1, (int) ($params['page']     ?? 1));

        // 1. Resolve period info → returns integer period ID and date range
        [$periodInfo, $intPeriodId] = self::resolvePeriodInfo($periodId, $year);

        // 2. Build base query
        $query = DB::table('app_overtime as ao')
            ->join('vw_accounts_details as e', 'e.id', '=', 'ao.idacct')
            ->leftJoin('overtime_rates as otr', function ($join) {
                $join->whereRaw('LOWER(TRIM(otr.code)) = LOWER(TRIM(ao.docnumber))');
            })
            // Join payroll_run_detail to retrieve hourly_rate per employee per pay run
            ->leftJoin('payroll_run_detail as prd', function ($join) use ($intPeriodId) {
                $join->on('prd.idacct', '=', 'ao.idacct');
                if ($intPeriodId) {
                    $join->where('prd.idpayperiod', $intPeriodId);
                }
            })
            ->select([
                'ao.id',
                'ao.idacct',
                'ao.date',
                'ao.stime',
                'ao.etime',
                'ao.planhrs',
                'ao.hrs',
                'ao.remarks',
                'ao.approvers',
                'ao.status as ot_status',
                'ao.idpayperiod',
                'otr.desc as ot_type_label',
                'otr.code as ot_type_code',
                'otr.rate as ot_rate',
                'e.empid',
                'e.fullname',
                'e.unit as department',
                'e.position',
                DB::raw('COALESCE(prd.hourly_rate, 0) as hourly_rate'),
                DB::raw('COALESCE(prd.daily_rate, 0)  as daily_rate'),
            ])
            ->where('ao.status', 1); // 1 = approved

        // 3. Filter by period
        if ($intPeriodId) {
            $query->where('ao.idpayperiod', $intPeriodId);
        } else {
            // Fall back to date range for "ALL" or unresolved periods
            $query->whereBetween('ao.date', [$periodInfo['start_date'], $periodInfo['end_date']]);
        }

        // 4. Apply search / filter conditions
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where(DB::raw('LOWER(e.empid)'),    'like', "%{$search}%")
                  ->orWhere(DB::raw('LOWER(e.fullname)'), 'like', "%{$search}%")
                  ->orWhere(DB::raw('LOWER(e.unit)'),     'like', "%{$search}%");
            });
        }

        if (!empty($otType)) {
            $query->where(function ($q) use ($otType) {
                $q->where(DB::raw('LOWER(otr.desc)'), 'like', '%' . strtolower($otType) . '%')
                  ->orWhere(DB::raw('LOWER(otr.code)'), 'like', '%' . strtolower($otType) . '%');
            });
        }

        if (!empty($department)) {
            $query->where('e.unit', $department);
        }

        $rawRows = $query->orderBy('e.fullname')->get();

        return self::formatResult($rawRows, $periodInfo, $perPage, $page);
    }

    // ─── Period Resolution ───────────────────────────────────────────────────

    /**
     * Resolve period info and return both the formatted period array and the
     * resolved integer PayPeriod ID (for safe WHERE clauses).
     *
     * @return array{0: array, 1: int|null}
     */
    private static function resolvePeriodInfo($periodId, int $year): array
    {
        $isAll = empty($periodId) || strtoupper((string) $periodId) === 'ALL';

        if (!$isAll) {
            // If $periodId is a non-numeric string like "2026-07-B",
            // look up the integer ID from payroll_period.period
            $resolvedId = $periodId;
            if (!is_numeric($periodId)) {
                $found = PayPeriod::where('period', $periodId)->first();
                $resolvedId = $found ? $found->id : null;
            }

            if ($resolvedId) {
                try {
                    $p = PayPeriod::find($resolvedId);
                    if ($p) {
                        $startLabel = $p->period_start ? date('M j', strtotime($p->period_start)) : '';
                        $endLabel   = $p->period_end   ? date('M j, Y', strtotime($p->period_end)) : '';
                        $periodInfo = [
                            'id'                 => $p->id,
                            'code'               => $p->period ?? (string) $p->id,
                            'description'        => "{$startLabel} - {$endLabel} Semi-Monthly Payroll",
                            'start_date'         => $p->period_start ?? "{$year}-01-01",
                            'end_date'           => $p->period_end   ?? "{$year}-12-31",
                            'payout_date'        => $p->paydate      ?? $p->period_end ?? "{$year}-12-31",
                            'pay_process_status' => (int) ($p->pay_process_status ?? 0),
                        ];
                        return [$periodInfo, (int) $p->id];
                    }
                } catch (\Throwable $e) {
                    // fall through
                }
            }
        }

        // Default: ALL periods for the year
        $periodInfo = [
            'id'                 => '',
            'code'               => 'ALL',
            'description'        => "All Pay Periods ({$year})",
            'start_date'         => "{$year}-01-01",
            'end_date'           => "{$year}-12-31",
            'payout_date'        => "{$year}-12-31",
            'pay_process_status' => 1,
        ];
        return [$periodInfo, null];
    }

    // ─── Result Formatting ──────────────────────────────────────────────────

    private static function formatResult($rawRows, array $periodInfo, int $perPage, int $page): array
    {
        // Group individual OT application rows by employee (idacct)
        $grouped = $rawRows->groupBy('idacct');

        $formatted = $grouped->map(function ($rows) {
            $first = $rows->first();

            // Hourly rate from payroll_run_detail; derive from daily if missing
            $hourlyRate = (float) ($first->hourly_rate ?? 0);
            if ($hourlyRate <= 0) {
                $dailyRate = (float) ($first->daily_rate ?? 0);
                $hourlyRate = $dailyRate > 0 ? round($dailyRate / 8, 4) : 0.00;
            }

            $breakdown     = [];
            $totalRendered = 0.0;
            $totalApproved = 0.0;
            $totalOtPay    = 0.0;

            foreach ($rows as $row) {
                $renderedHrs = (float) ($row->planhrs ?? 0);
                $approvedHrs = (float) ($row->hrs     ?? $row->planhrs ?? 0);
                $multiplier  = (float) ($row->ot_rate ?? 1.25);
                if ($multiplier <= 0) $multiplier = 1.25;

                $otPay = round($hourlyRate * $approvedHrs * $multiplier, 2);

                $otLabel  = $row->ot_type_label ?? self::deriveOtLabel($multiplier);
                $approver = self::resolveApprover($row->approvers ?? null);

                $statusLabel = match ((int) ($row->ot_status ?? 1)) {
                    1 => 'Approved',
                    2 => 'Rejected',
                    default => 'Pending',
                };

                $breakdown[] = [
                    'id'             => (int) $row->id,
                    'date'           => $row->date ?? '—',
                    'ot_type'        => $otLabel,
                    'start_time'     => $row->stime ? substr($row->stime, 0, 5) : '--:--',
                    'end_time'       => $row->etime ? substr($row->etime, 0, 5) : '--:--',
                    'rendered_hours' => $renderedHrs,
                    'approved_hours' => $approvedHrs,
                    'hourly_rate'    => $hourlyRate,
                    'multiplier'     => $multiplier,
                    'ot_pay'         => $otPay,
                    'remarks'        => $row->remarks ?? null,
                    'status'         => $statusLabel,
                    'approver'       => $approver,
                ];

                $totalRendered += $renderedHrs;
                $totalApproved += $approvedHrs;
                $totalOtPay    += $otPay;
            }

            return [
                'id'                   => (int) $first->idacct,
                'empid'                => $first->empid     ?? "EMP-{$first->idacct}",
                'fullname'             => $first->fullname  ?? "Employee #{$first->idacct}",
                'department'           => $first->department ?? 'General Operations',
                'position'             => $first->position  ?? 'Staff',
                'total_rendered_hours' => round($totalRendered, 2),
                'total_approved_hours' => round($totalApproved, 2),
                'hourly_rate'          => $hourlyRate,
                'total_ot_pay'         => round($totalOtPay, 2),
                'status'               => 'Processed',
                'breakdown'            => $breakdown,
            ];
        })->values();

        $summary = [
            'total_employees'      => $formatted->count(),
            'total_rendered_hours' => round((float) $formatted->sum('total_rendered_hours'), 2),
            'total_approved_hours' => round((float) $formatted->sum('total_approved_hours'), 2),
            'total_ot_pay'         => round((float) $formatted->sum('total_ot_pay'), 2),
        ];

        $totalCount = $formatted->count();
        $sliced     = $formatted->slice(($page - 1) * $perPage, $perPage)->values()->toArray();

        return [
            'period'  => $periodInfo,
            'summary' => $summary,
            'records' => $sliced,
            'count'   => $totalCount,
        ];
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────

    /**
     * Derive a human-readable OT type label from the rate multiplier.
     * Based on DOLE/HRMS-standard overtime rules.
     */
    private static function deriveOtLabel(float $multiplier): string
    {
        return match (true) {
            $multiplier >= 3.0  => 'Special Non-Working Holiday OT (330%)',
            $multiplier >= 2.6  => 'Regular Holiday OT Rest Day (260%)',
            $multiplier >= 2.0  => 'Regular Holiday OT (200%)',
            $multiplier >= 1.69 => 'Rest Day Special Holiday OT (169%)',
            $multiplier >= 1.5  => 'Rest Day Overtime (150%)',
            $multiplier >= 1.3  => 'Special Holiday OT (130%)',
            default             => 'Regular Overtime (125%)',
        };
    }

    /**
     * Resolve the approver display name from the approvers JSON column.
     */
    private static function resolveApprover(?string $approversJson): ?string
    {
        if (empty($approversJson)) {
            return null;
        }

        try {
            $decoded = json_decode($approversJson, true);
            if (!is_array($decoded) || empty($decoded)) {
                return null;
            }

            $first = reset($decoded);

            if (is_array($first)) {
                return $first['name'] ?? $first['fullname'] ?? $first['approver'] ?? null;
            }

            if (is_string($first)) {
                return $first;
            }
        } catch (\Throwable $e) {
            return null;
        }

        return null;
    }
}
