<?php

namespace App\Queries\TransactionLog;

use App\Queries\Query;
use App\Models\TransLog;
use Illuminate\Support\Facades\DB;

class GetTransactionLogsQuery extends Query
{
    public static function execute($params = [])
    {
        $search = $params['search'] ?? ($params['action'] ?? null);
        $moduleFilter = $params['module'] ?? null;
        $actionTypeFilter = $params['action_type'] ?? null;
        $dateFrom = $params['datefrom'] ?? null;
        $dateTo = $params['dateto'] ?? null;
        $sort = strtolower($params['sort'] ?? 'desc') === 'asc' ? 'asc' : 'desc';
        $entries = (int)($params['entries'] ?? 10);

        $query = TransLog::select(
            'translog.id',
            'translog.action',
            DB::raw("CASE
                        WHEN translog.action_type = 0 THEN 0
                        WHEN translog.action_type = 2 THEN 2
                        WHEN translog.action_type = 1 AND (LOWER(translog.action) LIKE '%delete%' OR LOWER(translog.action) LIKE '%remove%') THEN 2
                        WHEN translog.action_type = 1 AND (LOWER(translog.action) LIKE '%add%' OR LOWER(translog.action) LIKE '%create%' OR LOWER(translog.action) LIKE '%insert%') THEN 0
                        ELSE 1
                    END as action_type"),
            DB::raw("CASE
                        WHEN translog.action_type = 0 THEN 'Insert'
                        WHEN translog.action_type = 2 THEN 'Delete'
                        WHEN translog.action_type = 1 AND (LOWER(translog.action) LIKE '%delete%' OR LOWER(translog.action) LIKE '%remove%') THEN 'Delete'
                        WHEN translog.action_type = 1 AND (LOWER(translog.action) LIKE '%add%' OR LOWER(translog.action) LIKE '%create%' OR LOWER(translog.action) LIKE '%insert%') THEN 'Insert'
                        ELSE 'Update'
                    END as action_type_str"),
            'translog.module',
            'translog.oldvalue',
            'translog.newvalue',
            'translog.ip_address',
            'translog.mac_address',
            'translog.created_at',
            'translog.updated_at',
            DB::raw("DATE_FORMAT(translog.created_at, '%Y-%m-%d') as date"),
            DB::raw("DATE_FORMAT(translog.created_at, '%H:%i:%s') as time"),
            DB::raw("COALESCE(NULLIF(TRIM(CONCAT(COALESCE(accounts.fname, ''), ' ', COALESCE(accounts.lname, ''))), ''), accounts.email, 'System') as createdby"),
            'accounts.pic as profile',
            'accounts.pic'
        )->leftJoin('accounts', 'translog.createdby', '=', 'accounts.id');

        // Apply search keyword filter
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('translog.action', 'like', "%{$search}%")
                  ->orWhere('translog.module', 'like', "%{$search}%")
                  ->orWhere('translog.created_at', 'like', "%{$search}%")
                  ->orWhereRaw("(CASE
                                    WHEN translog.action_type = 0 THEN 'Insert'
                                    WHEN translog.action_type = 2 THEN 'Delete'
                                    WHEN translog.action_type = 1 AND (LOWER(translog.action) LIKE '%delete%' OR LOWER(translog.action) LIKE '%remove%') THEN 'Delete'
                                    WHEN translog.action_type = 1 AND (LOWER(translog.action) LIKE '%add%' OR LOWER(translog.action) LIKE '%create%' OR LOWER(translog.action) LIKE '%insert%') THEN 'Insert'
                                    ELSE 'Update'
                                  END) like ?", ["%{$search}%"])
                  ->orWhereRaw("COALESCE(NULLIF(TRIM(CONCAT(COALESCE(accounts.fname, ''), ' ', COALESCE(accounts.lname, ''))), ''), accounts.email) like ?", ["%{$search}%"]);
            });
        }

        // Apply module filter
        if ($moduleFilter && $moduleFilter !== 'All') {
            $query->where('translog.module', $moduleFilter);
        }

        // Apply action_type filter
        if (isset($actionTypeFilter) && $actionTypeFilter !== '' && $actionTypeFilter !== 'All') {
            $targetType = (int)$actionTypeFilter;
            $query->where(function ($q) use ($targetType) {
                if ($targetType === 2) {
                    $q->where('translog.action_type', 2)
                      ->orWhere(function ($sub) {
                          $sub->where('translog.action_type', 1)
                              ->where(function ($s) {
                                  $s->where('translog.action', 'like', '%delete%')
                                    ->orWhere('translog.action', 'like', '%deleted%')
                                    ->orWhere('translog.action', 'like', '%remove%')
                                    ->orWhere('translog.action', 'like', '%removed%');
                              });
                      });
                } elseif ($targetType === 0) {
                    $q->where('translog.action_type', 0)
                      ->orWhere(function ($sub) {
                          $sub->where('translog.action_type', 1)
                              ->where(function ($s) {
                                  $s->where('translog.action', 'like', '%add%')
                                    ->orWhere('translog.action', 'like', '%added%')
                                    ->orWhere('translog.action', 'like', '%create%')
                                    ->orWhere('translog.action', 'like', '%created%');
                              });
                      });
                } else {
                    $q->where('translog.action_type', 1)
                      ->where('translog.action', 'not like', '%delete%')
                      ->where('translog.action', 'not like', '%deleted%')
                      ->where('translog.action', 'not like', '%remove%')
                      ->where('translog.action', 'not like', '%removed%');
                }
            });
        }

        // Apply date range filter
        if ($dateFrom) {
            $query->whereDate('translog.created_at', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('translog.created_at', '<=', $dateTo);
        }

        $query->orderBy('translog.created_at', $sort);

        $paginated = $query->paginate($entries);

        // Compute summary metrics (Decision 5C canonical stats)
        $stats = [
            'total_today'   => TransLog::whereDate('created_at', now()->toDateString())->count(),
            'total_inserts' => TransLog::where('action_type', 0)->orWhere(fn($q) => $q->where('action_type', 1)->where('action', 'like', '%added%'))->count(),
            'total_updates' => TransLog::where('action_type', 1)->where('action', 'not like', '%deleted%')->where('action', 'not like', '%added%')->count(),
            'total_deletes' => TransLog::where('action_type', 2)->orWhere(fn($q) => $q->where('action_type', 1)->where('action', 'like', '%deleted%'))->count(),
            'total_audits'  => TransLog::count(),
        ];

        // Modules dropdown taxonomy list
        $existingModules = TransLog::distinct()->pluck('module')->filter()->values()->toArray();
        $modules = array_values(array_unique(array_merge(TransLog::MODULES, $existingModules)));

        return [
            'translog' => $paginated,
            'stats' => $stats,
            'modules' => $modules,
        ];
    }
}
