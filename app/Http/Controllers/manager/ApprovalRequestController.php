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
use App\Queries\Leave\HandleLeavesQuery;
use App\Queries\Overtime\HandleOvertimeQuery;

use App\Actions\Shift\SyncTimesheetShiftAction;
use App\Queries\ChangeShift\HandleChangeShiftQuery;
use App\Queries\AttendanceAdjustment\HandleAttendanceAdjustmentQuery;
use App\Queries\OfficialBusinessTrip\HandleOfficialBusinessTripQuery;
use App\Queries\PayPeriod\HandlePayPeriodQuery;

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
        
        $onlyRosterOrigin = ($request->query('source') === 'roster');
        $shifts = HandleChangeShiftQuery::pendingApproval($period, $onlyRosterOrigin);
        $adjustments = HandleAttendanceAdjustmentQuery::pendingApproval($period);
        $overtime = HandleOvertimeQuery::pendingApproval($period);
        $obt = HandleOfficialBusinessTripQuery::pendingApproval($period);
        $leaves = HandleLeavesQuery::pendingApproval($period);

        // Merge all five collections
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
            if (!empty($data['id']) && !empty($data['alias'])) {
                $data['data'] = [[
                    'id' => $data['id'],
                    'alias' => $data['alias'],
                ]];
            } else {
                return response()->json(['message' => 'No data provided'], 400);
            }
        }

        $aliases = [
            'cs' => AppChangeShift::class,
            'ot' => AppOvertime::class,
            'leave' => AppLeave::class,
            'obt' => AppOfficialBusinessTrip::class,
            'aa' => AppAdjustment::class,
        ];

        $userId = Auth::id();
        $globalStatus = $data['status'] ?? 1; // 1 = approve, 2 = decline
        $cancelReason = $data['cancel_reason'] ?? '';
        $responses = [];
        $isSingle = count($data['data']) === 1;

        foreach ($data['data'] as $item) {
            $alias = $item['alias'] ?? null;
            $modelClass = $aliases[$alias] ?? null;
            $id = $item['id'] ?? null;
            $itemStatus = $item['status'] ?? $globalStatus;
            $itemCancelReason = $item['cancel_reason'] ?? $cancelReason;

            if (!$modelClass || !$id) {
                $errMsg = $alias ? (ucfirst($alias) . ' request not found') : 'Invalid alias or ID';
                if ($isSingle) {
                    return response()->json(['message' => $errMsg], 422);
                }
                $responses[] = [
                    'id' => $id,
                    'alias' => $alias,
                    'status' => 'error',
                    'message' => $errMsg
                ];
                continue;
            }

            try {
                $result = \App\Handlers\Approval\ProcessApprovalDecisionHandler::execute([
                    'model_class'   => $modelClass,
                    'alias'         => $alias,
                    'id'            => $id,
                    'user_id'       => $userId,
                    'status'        => $itemStatus,
                    'cancel_reason' => $itemCancelReason,
                ]);

                $responses[] = $result;

            } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
                if ($isSingle) {
                    throw $e;
                }
                $responses[] = [
                    'id' => $id,
                    'alias' => $alias,
                    'status' => 'error',
                    'message' => json_decode($e->getResponse()->getContent(), true)['message'] ?? 'Error'
                ];
            } catch (\Exception $e) {
                if ($isSingle) {
                    return response()->json(['message' => $e->getMessage()], 400);
                }
                $responses[] = [
                    'id' => $id,
                    'alias' => $alias,
                    'status' => 'error',
                    'message' => $e->getMessage()
                ];
            }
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
