<?php

namespace App\Domain\Queries\Payroll;

use App\Domain\Queries\Query;
use App\Models\PayPeriodLockHistory;

class GetPayrollLockHistoryQuery extends Query
{
    public static function execute($params = [])
    {
        $history = PayPeriodLockHistory::with(['account', 'payPeriod'])
            ->orderBy('id', 'desc')
            ->get();

        $list = [];
        foreach ($history as $item) {
            $periodStr = 'N/A';
            if ($item->payPeriod) {
                $periodStr = $item->payPeriod->period_start . ' to ' . $item->payPeriod->period_end;
            }

            $list[] = [
                'id' => $item->id,
                'period' => $periodStr,
                'action' => $item->action,
                'created_by_name' => $item->account ? trim($item->account->fname . ' ' . $item->account->lname) : 'System Admin',
                'comments' => $item->comments ?? '',
                'created_at' => $item->created_at ? $item->created_at->format('Y-m-d H:i:s') : 'N/A'
            ];
        }

        return $list;
    }
}
