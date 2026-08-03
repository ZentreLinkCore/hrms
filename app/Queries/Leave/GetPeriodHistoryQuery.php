<?php

namespace App\Queries\Leave;

use App\Queries\Query;
use App\Models\LeaveConversionPeriod;

class GetPeriodHistoryQuery extends Query
{
    public static function execute($params = [])
    {
        $periods = LeaveConversionPeriod::orderBy('created_at', 'desc')->get();

        if ($periods->isEmpty()) {
            LeaveConversionPeriod::create([
                'code' => 'PER-' . date('Y') . '-001',
                'title' => 'CY ' . date('Y') . ' Annual Leave Cash Conversion',
                'start_date' => date('Y') . '-06-16',
                'end_date' => date('Y') . '-06-30',
                'status' => 'Open',
                'max_convertible_credits' => 15.00,
                'min_leave_retain' => 5.00,
            ]);
            $periods = LeaveConversionPeriod::orderBy('created_at', 'desc')->get();
        }

        return $periods->map(function ($period) {
            return [
                'id' => $period->id,
                'code' => $period->code,
                'title' => $period->title,
                'startDate' => $period->start_date,
                'endDate' => $period->end_date,
                'range' => \Carbon\Carbon::parse($period->start_date)->format('F d, Y') . ' - ' . \Carbon\Carbon::parse($period->end_date)->format('F d, Y'),
                'status' => $period->status,
                'maxConvertibleCredits' => (float)$period->max_convertible_credits,
                'minLeaveRetain' => (float)$period->min_leave_retain,
            ];
        });
    }
}
