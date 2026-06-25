<?php

namespace App\Domain\Queries\Timesheet;

use App\Domain\Queries\Query;
use App\Models\TkPeriodLockHistory;

class GetPeriodLockHistoryQuery extends Query
{
    public static function execute($params = [])
    {
        $history = TkPeriodLockHistory::with(['account', 'payPeriod'])
            ->orderBy('id', 'desc')
            ->get();

        $list = [];
        foreach ($history as $item) {
            $list[] = [
                'id' => $item->id,
                'period_start' => $item->payPeriod ? $item->payPeriod->period_start : 'N/A',
                'period_end' => $item->payPeriod ? $item->payPeriod->period_end : 'N/A',
                'action' => $item->action,
                'user' => $item->account ? $item->account->fname . ' ' . $item->account->lname : 'System Admin',
                'comments' => $item->comments ?? '',
                'timestamp' => $item->created_at ? $item->created_at->format('Y-m-d H:i:s') : 'N/A'
            ];
        }

        return $list;
    }
}
