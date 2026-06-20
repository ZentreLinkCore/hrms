<?php

namespace App\Http\Controllers\global;

use App\Http\Controllers\Controller;
use App\Models\TransLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionLogsController extends Controller
{
    public function index(Request $request) {
        $sort = $request['sort'] ?? null;
        $search = $request['search'] ?? null;
        $entries = $request['entries'] ?? 10;
        $moduleFilter = $request['module'] ?? null;
        $actionTypeFilter = $request['action_type'] ?? null;
        
        $query = TransLog::select(
            'translog.id', 
            'translog.action', 
            'translog.action_type', 
            DB::raw("CASE
                        WHEN translog.action_type = 0 THEN 'Insert'
                        WHEN translog.action_type = 1 THEN 'Update'
                        ELSE 'Delete'
                    END as action_type_str"),
            'translog.module', 
            'translog.newvalue', 
            'translog.oldvalue', 
            DB::raw("CONCAT(accounts.fname, ' ', accounts.lname) as createdby"),
            'translog.ip_address', 
            'translog.mac_address', 
            'translog.created_at', 
            'translog.updated_at'
        )->leftJoin('accounts', 'translog.createdby', '=', 'accounts.id');
        
        if ($sort) {
            $query->orderBy('created_at', $sort);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('translog.created_at', 'like', "%{$search}%")
                ->orWhere('translog.module', 'like', "%{$search}%")
                ->orWhere('translog.action', 'like', "%{$search}%")
                ->orWhereRaw("(CASE
                                WHEN translog.action_type = 0 THEN 'Insert'
                                WHEN translog.action_type = 1 THEN 'Update'
                                ELSE 'Delete'
                              END) like ?", ["%{$search}%"])
                ->orWhereRaw("CONCAT(accounts.fname, ' ', accounts.lname) like ?", ["%{$search}%"]);
            });
        }

        if ($moduleFilter) {
            $query->where('translog.module', $moduleFilter);
        }

        if (isset($actionTypeFilter) && $actionTypeFilter !== '') {
            $query->where('translog.action_type', $actionTypeFilter);
        }
        
        $translog = $query->paginate($entries);
        
        $translog->map(function ($logs) {
            $parseValue = function ($value) {
                if (is_null($value) || $value === '') {
                    return [];
                }
                if (is_array($value)) {
                    return $value;
                }
                $decoded = json_decode($value, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    return $decoded;
                }
                return ['value' => $value];
            };

            $oldValues = $parseValue($logs->oldvalue);
            $newValues = $parseValue($logs->newvalue);

            $oldValues = array_map(function($value) {
                return is_array($value) ? implode(', ', $value) : $value;
            }, $oldValues);
            $newValues = array_map(function($value) {
                return is_array($value) ? implode(', ', $value) : $value;
            }, $newValues);
            $logs->oldvalue = $oldValues;
            $logs->newvalue = $newValues;
            return $logs;
        })->toArray();

        $stats = [
            'total_today' => TransLog::whereDate('created_at', now()->toDateString())->count(),
            'total_inserts' => TransLog::where('action_type', 0)->count(),
            'total_updates' => TransLog::where('action_type', 1)->count(),
            'total_deletes' => TransLog::where('action_type', 2)->count(),
        ];

        $modules = TransLog::distinct()->pluck('module')->filter()->values()->toArray();
        
        return response()->json([
            'translog' => $translog,
            'stats' => $stats,
            'modules' => $modules
        ], 200);
    }
}
