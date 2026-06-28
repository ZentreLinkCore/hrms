<?php

namespace App\Http\Controllers\manager;

use App\Models\AppLeave;
use App\Models\PayPeriod;
use App\Models\AppOvertime;
use Illuminate\Http\Request;
use App\Models\AppAdjustment;
use App\Models\AppChangeShift;
use function PHPSTORM_META\map;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\AppOfficialBusinessTrip;
use App\Domain\Queries\Leave\HandleLeavesQuery;
use App\Domain\Queries\Overtime\HandleOvertimeQuery;

use App\Domain\Queries\ChangeShift\HandleChangeShiftQuery;
use App\Domain\Queries\AttendanceAdjustment\HandleAttendanceAdjustmentQuery;
use App\Domain\Queries\OfficialBusinessTrip\HandleOfficialBusinessTripQuery;
use App\Domain\Queries\PayPeriod\HandlePayPeriodQuery;

class ApprovalRequestController extends Controller
{
    public function index(Request $request)
    {
        $req = $request->all();
        $cutoff_period = HandlePayPeriodQuery::current_payperiod($req);
        
        if (!$cutoff_period) {
            return response()->json(['message' => 'No cutoff period found'], 404);
        }
        
        $period = array(
            'id' => $cutoff_period->id,
            'period_start' => $cutoff_period->period_start,
            'period_end' => $cutoff_period->period_end,
        );
        
        if (!empty($req['period'])) {
            if (isset($req['period'][0])) {
                $period['period_start'] = \Carbon\Carbon::parse($req['period'][0])->addDay()->toDateString();
            }
            if (isset($req['period'][1])) {
                $period['period_end'] = \Carbon\Carbon::parse($req['period'][1])->addDay()->toDateString();
            }
        }
        
        $shifts = HandleChangeShiftQuery::pendingApproval($period);
        $adjustments = HandleAttendanceAdjustmentQuery::pendingApproval($period);
        $overtime = HandleOvertimeQuery::pendingApproval($period);
        $obt = HandleOfficialBusinessTripQuery::pendingApproval($period);
        $leaves = HandleLeavesQuery::pendingApproval($period);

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
    
    public function store(Request $request)
    {
        $data = $request->all();

        if (empty($data['data']) || !is_array($data['data'])) {
            return response()->json(['message' => 'No data provided'], 400);
        }

        $aliases = [
            'cs' => AppChangeShift::class,
            'ot' => AppOvertime::class,
            'leave' => AppLeave::class,
            'obt' => AppOfficialBusinessTrip::class,
            'aa' => AppAdjustment::class,
        ];

        $responses = [];

        foreach ($data['data'] as $item) {
            $alias = $item['alias'] ?? null;
            $modelClass = $aliases[$alias] ?? null;
            $id = $item['id'] ?? null;
            $count = $item['count'] ?? 0;
            $status = $data['status'] ?? null;

            if (!$modelClass || !$id) {
                $responses[] = [
                    'id' => $id,
                    'alias' => $alias,
                    'status' => 'error',
                    'message' => 'Invalid alias or ID'
                ];
                continue;
            }

            $record = $modelClass::find($id);

            if (!$record) {
                $responses[] = [
                    'id' => $id,
                    'alias' => $alias,
                    'status' => 'error',
                    'message' => ucfirst($alias) . ' request not found'
                ];
                continue;
            }

            if ($count === 1) {
                $record->status = 1;
                $record->date_approve = now();
            }

            if ($status == 2) {
                $record->cancelby = Auth::id();
                $record->cancel_at = now();
                $record->cancel_reason = $data['cancel_reason'] ?? '';
                $record->status = 2;
            }

            $record->approvers = json_encode($item['approvers'] ?? []);
            $record->save();

            $responses[] = [
                'id' => $id,
                'alias' => $alias,
                'status' => 'success',
                'message' => ucfirst($alias) . ' request updated successfully'
            ];
        }

        return response()->json(['results' => $responses], 200);
    }

    public function getCancellations(Request $request)
    {
        return response()->json([
            'data' => [],
        ], 200);
    }

    public function approveCancellation(Request $request)
    {
        return response()->json([
            'message' => 'Cancellation processed successfully'
        ], 200);
    }
}
