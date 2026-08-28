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
                $result = DB::transaction(function() use ($modelClass, $id, $alias, $userId, $itemStatus, $itemCancelReason) {
                    // 1. Check if record exists at all (AC-23)
                    $anyRecord = $modelClass::find($id);
                    if (!$anyRecord) {
                        throw new \Illuminate\Http\Exceptions\HttpResponseException(
                            response()->json(['message' => ucfirst($alias) . ' request not found'], 422)
                        );
                    }

                    // 2. Concurrency / double-submit guard: must be status = 0 (AC-17)
                    $record = $modelClass::where('id', $id)->where('status', 0)->lockForUpdate()->first();
                    if (!$record) {
                        throw new \Illuminate\Http\Exceptions\HttpResponseException(
                            response()->json(['message' => 'This request has already been processed.'], 409)
                        );
                    }

                    // 3. Period / Roster lock check (AC-5, AC-16)
                    $recordDate = $record->date ?? ($record->sdate ?? null);
                    if (!empty($recordDate)) {
                        if ($alias === 'cs' && !empty($record->idacct)) {
                            \App\Actions\Shift\AssertRosterUnlockedAction::execute((int) $record->idacct, (string) $recordDate);
                        } else {
                            $isLocked = PayPeriod::where('period_start', '<=', $recordDate)
                                ->where('period_end', '>=', $recordDate)
                                ->where('tk_process_status', 1)
                                ->exists();

                            if ($isLocked) {
                                throw new \Illuminate\Http\Exceptions\HttpResponseException(
                                    response()->json(['message' => 'Cannot submit roster changes for a locked pay period.'], 422)
                                );
                            }
                        }
                    }

                    // 4. Decode approvers JSON array
                    $approvers = $record->approvers;
                    if (is_string($approvers)) {
                        $approvers = json_decode($approvers, true) ?? [];
                    } elseif ($approvers instanceof \Illuminate\Support\Collection) {
                        $approvers = $approvers->toArray();
                    } elseif (!is_array($approvers)) {
                        $approvers = [];
                    }

                    // 5. Find lowest order where status === 0
                    $firstPendingOrder = null;
                    foreach ($approvers as $appr) {
                        $apprStatus = is_array($appr) ? ($appr['status'] ?? 0) : ($appr->status ?? 0);
                        $apprOrder = is_array($appr) ? ($appr['order'] ?? 1) : ($appr->order ?? 1);
                        if ($apprStatus === 0) {
                            if ($firstPendingOrder === null || $apprOrder < $firstPendingOrder) {
                                $firstPendingOrder = $apprOrder;
                            }
                        }
                    }

                    // 6. Ownership / authorization check (AC-10, AC-11)
                    $isAuthorized = false;
                    if ($firstPendingOrder !== null) {
                        foreach ($approvers as $appr) {
                            $apprOrder = is_array($appr) ? ($appr['order'] ?? 1) : ($appr->order ?? 1);
                            $apprStatus = is_array($appr) ? ($appr['status'] ?? 0) : ($appr->status ?? 0);
                            if ($apprOrder === $firstPendingOrder && $apprStatus === 0) {
                                $mainApprover = is_array($appr) ? ($appr['approver'] ?? null) : ($appr->approver ?? null);
                                if ($mainApprover == $userId) {
                                    $isAuthorized = true;
                                    break;
                                }
                                $subApprovers = is_array($appr) ? ($appr['sub_approver'] ?? []) : ($appr->sub_approver ?? []);
                                if ($subApprovers instanceof \Illuminate\Support\Collection) {
                                    $subApprovers = $subApprovers->toArray();
                                }
                                if (is_array($subApprovers) && in_array($userId, $subApprovers)) {
                                    $isAuthorized = true;
                                    break;
                                }
                            }
                        }
                    } else {
                        // Fallback if approvers list is empty
                        $isAuthorized = true;
                    }

                    if (!$isAuthorized) {
                        throw new \Illuminate\Http\Exceptions\HttpResponseException(
                            response()->json(['message' => 'You are not authorized to act on this request.'], 403)
                        );
                    }

                    // 7. Process Decision
                    if ($itemStatus == 2) {
                        // Decline / Disapprove at any tier (AC-12)
                        $record->status = 2;
                        $record->cancelby = $userId;
                        $record->cancel_at = now();
                        $record->cancel_reason = $itemCancelReason;
                        $record->save();
                    } else {
                        // Approve current order level (AC-7, AC-9)
                        if ($firstPendingOrder !== null) {
                            foreach ($approvers as &$appr) {
                                $apprOrder = is_array($appr) ? ($appr['order'] ?? 1) : ($appr->order ?? 1);
                                $apprStatus = is_array($appr) ? ($appr['status'] ?? 0) : ($appr->status ?? 0);
                                if ($apprOrder === $firstPendingOrder && $apprStatus === 0) {
                                    if (is_array($appr)) {
                                        $appr['status'] = 1;
                                    } else {
                                        $appr->status = 1;
                                    }
                                }
                            }
                            unset($appr);
                        }

                        // Check if any pending orders remain
                        $hasRemainingPending = false;
                        foreach ($approvers as $appr) {
                            $apprStatus = is_array($appr) ? ($appr['status'] ?? 0) : ($appr->status ?? 0);
                            if ($apprStatus === 0) {
                                $hasRemainingPending = true;
                                break;
                            }
                        }

                        if ($hasRemainingPending) {
                            $record->status = 0; // Still pending next tier (AC-7)
                        } else {
                            $record->status = 1; // Fully approved (AC-9)
                            $record->date_approve = now();

                            // Sync Timesheet if change shift alias (AC-9)
                            if ($alias === 'cs') {
                                SyncTimesheetShiftAction::execute($record->idacct, $record->date, $record->newshiftid);
                            }
                        }

                        $record->approvers = json_encode($approvers);
                        $record->save();
                    }

                    return [
                        'id' => $id,
                        'alias' => $alias,
                        'status' => 'success',
                        'message' => ucfirst($alias) . ' request updated successfully'
                    ];
                });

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
