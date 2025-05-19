<?php

namespace App\Http\Controllers\manager;

use App\Models\AppLeave;
use App\Models\PayPeriod;
use App\Models\AppOvertime;
use Illuminate\Http\Request;
use App\Models\AppAdjustment;
use App\Models\AppChangeShift;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\AppOfficialBusinessTrip;

use function PHPSTORM_META\map;

class ApprovalRequestController extends Controller
{
    public function index(Request $request)
    {
        $req = $request->all();
        $cutoff_period = PayPeriod::current_payperiod($req);
        
        $period = array(
            'id' => $cutoff_period->id,
            'period_start' => $cutoff_period->period_start,
            'period_end' => $cutoff_period->period_end,
        );
        
        if (!empty($req['period'])) {
            // if (isset($req['period']['id'])) {
            //     $period['id'] = $req['period']['id'];
            // }
            
            if (isset($req['period'][0])) {
                $period['period_start'] = \Carbon\Carbon::parse($req['period'][0])->addDay()->toDateString();
            }
            if (isset($req['period'][1])) {
                $period['period_end'] = \Carbon\Carbon::parse($req['period'][1])->addDay()->toDateString();
            }
        }
        
        $shifts = AppChangeShift::pendingApproval($period);
        $adjustments = AppAdjustment::pendingApproval($period);
        $overtime = AppOvertime::pendingApproval($period);
        $obt = AppOfficialBusinessTrip::pendingApproval($period);
        $leaves = AppLeave::pendingApproval($period);

        // Merge all three collections
        $merged = collect([$shifts, $adjustments, $overtime, $obt, $leaves])->flatten(1);

        if (!empty($req['filter']) && $req['filter'] !== 'all') {
            $merged = $merged->where('alias', $req['filter'])->values();
        }
        return response()->json([
            'data' => $merged,
            'period' => $period,
        ], 200);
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
