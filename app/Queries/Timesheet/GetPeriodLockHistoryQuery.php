<?php

namespace App\Queries\Timesheet;

use App\Queries\Query;
use App\Models\TkPeriodLockHistory;

class GetPeriodLockHistoryQuery extends Query
{
    public static function execute($params = [])
    {
        $query = TkPeriodLockHistory::with(['account', 'payPeriod', 'unit'])
            ->orderBy('id', 'desc');

        if (isset($params['idunit'])) {
            if ($params['idunit'] === 'all') {
                // Return all roster-specific locks (where idunit is not null) or all locks
                $query->whereNotNull('idunit');
            } elseif (is_numeric($params['idunit'])) {
                $query->where('idunit', (int) $params['idunit']);
            }
        } else {
            // Default: timesheet closing history (where idunit is null) to preserve backward compatibility (AC-42)
            $query->whereNull('idunit');
        }

        if (!empty($params['idperiod'])) {
            $query->where('idpayperiod', (int) $params['idperiod']);
        }

        $history = $query->get();

        $list = [];
        foreach ($history as $item) {
            $list[] = [
                'id'           => $item->id,
                'unit'         => $item->unit ? $item->unit->name : 'All Units',
                'period_start' => $item->payPeriod ? $item->payPeriod->period_start : 'N/A',
                'period_end'   => $item->payPeriod ? $item->payPeriod->period_end : 'N/A',
                'action'       => $item->action,
                'user'         => $item->account ? trim(($item->account->fname ?? '') . ' ' . ($item->account->lname ?? '')) : 'System Admin',
                'comments'     => $item->comments ?? '',
                'timestamp'    => $item->created_at ? $item->created_at->format('Y-m-d H:i:s') : 'N/A'
            ];
        }

        return $list;
    }
}
