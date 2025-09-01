<?php

namespace App\Domain\Queries\PayPeriod;

use App\Domain\Queries\Query;
use App\Models\PayPeriod;

class HandlePayPeriodQuery extends Query
{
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
            $payperiod = PayPeriod::where('status', 0)->first();
        }

        return $payperiod;
    }
}