<?php

namespace App\Http\Controllers\global;

use App\Http\Controllers\Controller;
use App\Models\TransLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionLogsController extends Controller
{
    public function index() {
        $translog = TransLog::paginate(10);
        
        $translog->map(function ($logs) {
            $oldValues = json_decode($logs->oldvalue, true);
            $newValues = json_decode($logs->newvalue, true);
            $oldValues = is_array($oldValues) ? $oldValues : [];
            $newValues = is_array($newValues) ? $newValues : [];
            $oldValues = array_map(function($value) {
                return is_array($value) ? implode(', ', $value) : $value;
            }, $oldValues);
            $newValues = array_map(function($value) {
                return is_array($value) ? implode(', ', $value) : $value;
            }, $newValues);
            $logs->oldvalue = $oldValues;
            $logs->newvalue = $newValues;
            $logs->createdby = DB::table('accounts')->where('id', $logs->createdby)->value('fname') . ' ' . DB::table('accounts')->where('id', $logs->createdby)->value('lname');
            $logs->ip_address = $logs->ip_address;
            $logs->mac_address = $logs->mac_address;
            $logs->action_type_str = $logs->action_type == 0 ? 'Insert' : ($logs->action_type == 1 ? 'Update' : 'Delete');
            return $logs;
        })->toArray();
        
        return response()->json([
            'translog' => $translog
        ], 200);
    }
}
