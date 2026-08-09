<?php

namespace App\Queries\PayPeriod;

use App\Queries\Query;
use App\Models\PayPeriod;

class HandlePayPeriodQuery extends Query
{
    public static function handlePeriod($req = array()) {
        $cutoff_period = self::current_payperiod($req);

        if (!$cutoff_period) {
            return response()->json(['message' => 'No cutoff period found'], 404);
        }

        $period = [
            'id' => $cutoff_period->id,
            'tk_process_status' => $cutoff_period->tk_process_status,
            'period_start' => $cutoff_period->period_start,
            'period_end' => $cutoff_period->period_end,
            'period_type' => $cutoff_period->period_type ?? null,
            'check_period_flag' => true,
        ];
        
        if (!empty($req['from']) && !empty($req['to']) && 
            empty($req['prev']) && empty($req['next']) && empty($req['reload'])) {

            // Override from/to if period array is provided
            if (!empty($req['period']) && is_array($req['period']) && count($req['period']) == 2) {
                $req['from'] = date('Y-m-d', strtotime($req['period'][0]));
                $req['to'] = date('Y-m-d', strtotime($req['period'][1]));
            }

            $checkPeriod = PayPeriod::where('period_start', $req['from'])
                ->where('period_end', $req['to'])
                ->first();

            $period['check_period_flag'] = false;
            if ($checkPeriod) {
                $period['id'] = $checkPeriod->id;
                $period['tk_process_status'] = $checkPeriod->tk_process_status;
                $period['period_type'] = $checkPeriod->period_type;
                $period['check_period_flag'] = true;
            }

            $period['period_start'] = $req['from'];
            $period['period_end'] = $req['to'];
        }
        
        return $period;

    }
    
    public static function current_payperiod($req = array()) {
        $payperiod = null;

        if (!empty($req['idperiod'])) {
            $query = PayPeriod::query();

            if (!empty($req['next'])) {
                $query->where('id', '>', $req['idperiod'])->orderBy('id', 'asc');
            } elseif (!empty($req['prev'])) {
                $query->where('id', '<', $req['idperiod'])->orderBy('id', 'desc');
            } else {
                $query->where('id', $req['idperiod']);
            }

            $payperiod = $query->first();
        }

        if (!$payperiod) {
            // Priority 1: Oldest open period where tk_process_status = 0 (unprocessed / unlocked)
            $payperiod = PayPeriod::where('tk_process_status', 0)
                ->orderBy('id', 'asc')
                ->first();
        }

        if (!$payperiod) {
            // Priority 2: Oldest period where status = 0
            $payperiod = PayPeriod::where('status', 0)
                ->orderBy('id', 'asc')
                ->first();
        }

        if (!$payperiod) {
            // Priority 3: Fallback to latest period overall
            $payperiod = PayPeriod::orderBy('id', 'desc')->first();
        }

        return $payperiod;
    }
    
    /**
     * Curated period set: every closed (tk_process_status = 1) period for the
     * given year, plus the single oldest still-open period — the one actively
     * being processed — so it stays selectable/default even before it's locked.
     */
    public static function rawTimesheetPeriods($year = null) {
        $year = $year ?: now()->year;

        return PayPeriod::fromSub(function ($query) {
            $query->select('id', 'period', 'period_start', 'period_end', 'paydate', 'tk_process_status', 'pay_process_status', 'status', 'year_end')
                ->selectRaw('ROW_NUMBER() OVER (PARTITION BY tk_process_status ORDER BY id ASC) AS rn')
                ->from('payroll_period')
                ->whereIn('tk_process_status', [1, 0]);
        }, 't')
        ->where(function ($query) use ($year) {
            $query->where('tk_process_status', 1)->where('year_end', $year);
        })
        ->orWhere(function ($query) {
            $query->where('tk_process_status', 0)
                ->where('rn', 1);
        })
        ->orderByDesc('id')
        ->get(['id', 'period', 'period_start', 'period_end', 'paydate', 'tk_process_status', 'pay_process_status', 'status']);
    }

    public static function timesheet_periods() {
        try {
            return self::rawTimesheetPeriods()
                ->map(function ($pp) {
                    $pStart = date('M j, Y', strtotime($pp->period_start));
                    $pEnd   = date('M j, Y', strtotime($pp->period_end));
                    return [
                        'value' => (string)$pp->id,
                        'label' => "{$pStart} - {$pEnd}",
                    ];
                })
                ->toArray();
        } catch (\Throwable $e) {
            return PayPeriod::query()
                ->orderByDesc('id')
                ->limit(24)
                ->get()
                ->map(function ($pp) {
                    $pStart = date('M j, Y', strtotime($pp->period_start ?? 'now'));
                    $pEnd   = date('M j, Y', strtotime($pp->period_end ?? 'now'));
                    return [
                        'value' => (string)$pp->id,
                        'label' => "{$pStart} - {$pEnd}",
                    ];
                })
                ->toArray();
        }
    }
}