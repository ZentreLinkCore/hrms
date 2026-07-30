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
                $req['from'] = date('Y-m-d', strtotime($req['period'][0] . ' +1 day'));
                $req['to'] = date('Y-m-d', strtotime($req['period'][1] . ' +1 day'));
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
            $payperiod = PayPeriod::where('status', 0)->orderBy('id', 'asc')->first();
        }

        return $payperiod;
    }
}