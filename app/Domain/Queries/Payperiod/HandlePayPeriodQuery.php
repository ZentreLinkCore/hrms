<?php

namespace App\Domain\Queries\PayPeriod;

use App\Domain\Queries\Query;
use App\Models\PayPeriod;

class HandlePayPeriodQuery extends Query
{
    public static function current_payperiod($req = array()) {
        
        $payperiod = PayPeriod::where('status', 0)->first();
        
        if(isset($req['idperiod']) && $req['idperiod'] && empty($req['prev']) && empty($req['next'])) {
            $payperiod = PayPeriod::where('id', $req['idperiod'])->first();
        }
        
        if (isset($req['prev'])) {
            $payperiod = PayPeriod::where('id', '<', $req['idperiod'])
                ->orderBy('id', 'desc')
                ->first();            
        } elseif (isset($req['next'])) {
            $payperiod = PayPeriod::where('id', '>', $req['idperiod'])
                ->orderBy('id', 'asc')
                ->first();
        }

        return $payperiod;
    }

    public static function getCutoffPeriodByDate($date) {
        $payperiod = PayPeriod::where('status', 0)->first();
        
        if(!empty($date['start_date']) && !empty($date['end_date'])){
            $payperiod = PayPeriod::where('period_start',$date['from'])->where('period_end',$date['to'])->first();
        }

        return $payperiod;
    }
}