<?php

namespace App\Domain\Queries\tk;

use App\Domain\Queries\Query;
use App\Models\TransLog;
use Illuminate\Support\Facades\DB;

class GetTransactionLogsQuery extends Query
{
    public static function execute($params = [])
    {
        $action = $params['action'] ?? null;
        $moduleFilter = $params['module'] ?? null;
        $dateFrom = $params['datefrom'] ?? null;
        $dateTo = $params['dateto'] ?? null;
        $entries = $params['entries'] ?? 10;

        $query = TransLog::select(
            'translog.id',
            'translog.action',
            'translog.action_type',
            'translog.module',
            'translog.oldvalue',
            'translog.newvalue',
            DB::raw("DATE_FORMAT(translog.created_at, '%Y-%m-%d') as date"),
            DB::raw("DATE_FORMAT(translog.created_at, '%H:%i:%s') as time"),
            DB::raw("CONCAT(accounts.fname, ' ', accounts.lname) as createdby")
        )->leftJoin('accounts', 'translog.createdby', '=', 'accounts.id');

        // Apply filters
        if ($action) {
            $query->where(function ($q) use ($action) {
                $q->where('translog.action', 'like', "%{$action}%")
                  ->orWhere('translog.module', 'like', "%{$action}%")
                  ->orWhereRaw("CONCAT(accounts.fname, ' ', accounts.lname) like ?", ["%{$action}%"]);
            });
        }

        if ($moduleFilter && $moduleFilter !== 'All') {
            $query->where('translog.module', $moduleFilter);
        }

        if ($dateFrom) {
            $query->whereDate('translog.created_at', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('translog.created_at', '<=', $dateTo);
        }

        $query->orderBy('translog.created_at', 'desc');

        $paginated = $query->paginate($entries);

        // Format oldvalue and newvalue into readable string representations
        $formatValue = function ($value) {
            if (is_null($value)) {
                return '';
            }
            if (is_array($value)) {
                $parts = [];
                foreach ($value as $k => $v) {
                    $valStr = is_array($v) ? json_encode($v) : (string)$v;
                    if (is_numeric($k)) {
                        $parts[] = $valStr;
                    } else {
                        $parts[] = "$k: $valStr";
                    }
                }
                return implode(', ', $parts);
            }
            return (string)$value;
        };

        $paginated->getCollection()->transform(function ($log) use ($formatValue) {
            $log->oldvalue = $formatValue($log->oldvalue);
            $log->newvalue = $formatValue($log->newvalue);
            return $log;
        });

        // Compute stats for audit log breakdown
        $totalAudits = TransLog::count();
        $timesheetClosing = TransLog::where('module', 'Timesheet Closing')->count();
        $adjustments = TransLog::where('module', 'Timesheet Adjustment')->count();
        $biometricSyncs = TransLog::where('module', 'Biometric Sync')->count();

        return [
            'translog' => $paginated,
            'stats' => [
                'totalAudits' => $totalAudits,
                'timesheetClosing' => $timesheetClosing,
                'adjustments' => $adjustments,
                'biometricSyncs' => $biometricSyncs
            ]
        ];
    }
}
