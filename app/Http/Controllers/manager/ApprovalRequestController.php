<?php

namespace App\Http\Controllers\manager;

use Illuminate\Http\Request;
use App\Models\AppChangeShift;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\AppAdjustment;
use App\Models\AppLeave;
use App\Models\AppOfficialBusinessTrip;
use App\Models\AppOvertime;
use Illuminate\Support\Facades\Auth;

class ApprovalRequestController extends Controller
{
    public function index()
    {
        $shifts = AppChangeShift::pendingApproval();
        $adjustments = AppAdjustment::pendingApproval();
        $overtime = AppOvertime::pendingApproval();
        $obt = AppOfficialBusinessTrip::pendingApproval();
        $leaves = AppLeave::pendingApproval();

        // Merge all three collections
        $merged = collect([$shifts, $adjustments, $overtime, $obt, $leaves])->flatten(1);

        return response()->json($merged, 200);
    }
    
    public function store(Request $request){
        $data = $request->all();
        
        if (!$data) {
            return response()->json(['message' => 'No data provided'], 400);
        }
        
        $aliases = [
            'cs' => AppChangeShift::class,
            'ot' => AppOvertime::class,
            'leave' => AppLeave::class,
            'obt' => AppOfficialBusinessTrip::class,
            'aa' => AppAdjustment::class,
        ];

        if (is_array($data['data'] ?? null) && !empty($data['data']) && isset($data['alias'], $aliases[$data['alias']])) {
            $modelClass = $aliases[$data['alias']];
            $record = $modelClass::find($data['id'] ?? null);

            if (!$record) {
                return response()->json(['message' => ucfirst($data['alias']) . ' request not found'], 404);
            }

            if (($data['count'] ?? 0) === 1) {
                $record->status = 1;
                $record->date_approve = now();
            }
            
            if ($data['status'] == 2) {
                $record->cancelby = Auth::id();
                $record->cancel_at = now();
                $record->cancel_reason = $data['cancel_reason'] ?? '';
                $record->status = 2;
            }

            $record->approvers = json_encode($data['data']);
            $record->save();

            return response()->json([
                'message' => ucfirst($data['alias']) . ' request updated successfully'
            ], 200);
        }
    }
}
