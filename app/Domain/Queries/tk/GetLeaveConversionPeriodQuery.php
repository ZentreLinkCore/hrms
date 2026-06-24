<?php

namespace App\Domain\Queries\tk;

use App\Domain\Queries\Query;
use App\Models\LeaveConversionPeriod;

class GetLeaveConversionPeriodQuery extends Query
{
    public static function execute($params = [])
    {
        $period = LeaveConversionPeriod::orderBy('created_at', 'desc')->first();

        if (!$period) {
            $period = LeaveConversionPeriod::create([
                'code' => 'PER-' . date('Y') . '-001',
                'title' => 'CY ' . date('Y') . ' Annual Leave Cash Conversion',
                'start_date' => date('Y') . '-06-16',
                'end_date' => date('Y') . '-06-30',
                'status' => 'Open',
                'max_convertible_credits' => 15.00,
                'min_leave_retain' => 5.00,
            ]);
        }

        return [
            'id' => $period->code,
            'title' => $period->title,
            'range' => \Carbon\Carbon::parse($period->start_date)->format('F d, Y') . ' - ' . \Carbon\Carbon::parse($period->end_date)->format('F d, Y'),
            'status' => $period->status,
            'maxConvertibleCredits' => (float)$period->max_convertible_credits,
            'minLeaveRetain' => (float)$period->min_leave_retain,
        ];
    }
}
