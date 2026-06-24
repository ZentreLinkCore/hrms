<?php

namespace App\Domain\Handlers\tk;

use App\Domain\Handlers\Handler;
use App\Models\LeaveConversionPeriod;

class UpdateLeaveConversionPeriodHandler extends Handler
{
    public static function execute($params = [])
    {
        $status = $params['status'];

        $period = LeaveConversionPeriod::orderBy('created_at', 'desc')->first();

        if ($period) {
            $period->status = $status;
            $period->save();
        }

        return [
            'success' => true,
            'period' => $period ? [
                'id' => $period->code,
                'title' => $period->title,
                'range' => \Carbon\Carbon::parse($period->start_date)->format('F d, Y') . ' - ' . \Carbon\Carbon::parse($period->end_date)->format('F d, Y'),
                'status' => $period->status,
                'maxConvertibleCredits' => (float)$period->max_convertible_credits,
                'minLeaveRetain' => (float)$period->min_leave_retain,
            ] : null
        ];
    }
}
