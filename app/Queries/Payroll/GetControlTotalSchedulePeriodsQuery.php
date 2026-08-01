<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\PayPeriod;
use App\Models\PayrollRun;

/**
 * Fetches available payroll periods for the Control Total Schedule filter dropdown.
 * Returns ONLY periods that have at least one completed/processed payroll run.
 *
 * GET /api/payroll/payroll-reports/prooflist/control-total-schedule/periods
 */
class GetControlTotalSchedulePeriodsQuery extends Query
{
    public static function execute($params = [])
    {
        $limit = (int) ($params['limit'] ?? 24);
        $cycle = $params['cycle'] ?? 'regular';

        // Retrieve period IDs with an active payroll run
        $processedPeriodIds = PayrollRun::where('cycle', $cycle)
            ->pluck('idpayperiod')
            ->filter()
            ->unique()
            ->values()
            ->all();

        $query = PayPeriod::query();

        // Optional filter by year (e.g. 2026)
        if (!empty($params['year'])) {
            $query->whereYear('period_start', $params['year']);
        }

        // Restrict to ONLY processed periods (exist in payroll_run OR pay_process_status=1 OR status=1)
        $query->where(function ($q) use ($processedPeriodIds) {
            if (!empty($processedPeriodIds)) {
                $q->whereIn('id', $processedPeriodIds);
            }
            $q->orWhere('pay_process_status', 1)
              ->orWhere('status', 1);
        });

        $periods = $query->orderBy('period_start', 'desc')
            ->limit($limit)
            ->get(['id', 'period', 'period_start', 'period_end', 'paydate', 'pay_process_status', 'status']);

        return $periods->map(function ($p) {
            // Map pay_process_status → frontend status label
            $status = 'Draft';
            if ((int) $p->pay_process_status === 1) {
                $status = 'Processing';
            }
            if ((int) $p->status === 1) {
                $status = 'Closed';
            }

            return [
                'id'           => $p->id,
                'code'         => $p->period ?? ('PP-' . $p->period_start),
                'name'         => self::periodLabel($p->period_start, $p->period_end),
                'period_start' => $p->period_start,
                'period_end'   => $p->period_end,
                'payout_date'  => $p->paydate,
                'status'       => $status,
            ];
        })->values()->all();
    }

    /**
     * Build a human-readable period label.
     * e.g. "July 16 - July 31, 2026 (2nd Half)"
     */
    private static function periodLabel($start, $end): string
    {
        try {
            $s = \Carbon\Carbon::parse($start);
            $e = \Carbon\Carbon::parse($end);
            $half = $s->day <= 15 ? '1st Half' : '2nd Half';
            return $s->format('F j') . ' - ' . $e->format('F j, Y') . ' (' . $half . ')';
        } catch (\Throwable $ex) {
            return $start . ' - ' . $end;
        }
    }
}
