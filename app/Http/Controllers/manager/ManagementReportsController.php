<?php

namespace App\Http\Controllers\manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AppAdjustment;
use Illuminate\Support\Facades\Auth;
use App\Domain\Queries\ManagementReports\GetManagementReportsQuery;

class ManagementReportsController extends Controller
{
    public function getTardiness(Request $request)
    {
        $userId = Auth::id();
        $res = GetManagementReportsQuery::getTardiness($userId, $request->all());
        return response()->json($res);
    }

    public function getUndertime(Request $request)
    {
        $userId = Auth::id();
        $res = GetManagementReportsQuery::getUndertime($userId, $request->all());
        return response()->json($res);
    }

    public function getAbsences(Request $request)
    {
        $userId = Auth::id();
        $res = GetManagementReportsQuery::getAbsences($userId, $request->all());
        return response()->json($res);
    }

    public function getResolutions(Request $request)
    {
        $userId = Auth::id();
        $res = GetManagementReportsQuery::getResolutions($userId, $request->all());
        return response()->json($res);
    }

    public function resolveTicket(Request $request)
    {
        $request->validate([
            'ticketId' => 'required',
            'status' => 'required|in:approved,rejected',
            'comments' => 'nullable|string'
        ]);

        $ticketId = $request->input('ticketId');
        $status = $request->input('status');
        $comments = $request->input('comments', '');

        $record = AppAdjustment::find($ticketId);

        if (!$record) {
            return response()->json(['success' => false, 'message' => 'Discrepancy ticket not found.'], 404);
        }

        $userId = Auth::id();

        if ($status === 'approved') {
            $record->status = 1;
            $record->date_approve = now();
            
            $approvers = json_decode($record->approvers, true) ?? [];
            $updated = false;
            foreach ($approvers as &$approver) {
                if ($approver['approver'] == $userId || (isset($approver['sub_approver']) && is_array($approver['sub_approver']) && in_array($userId, $approver['sub_approver']))) {
                    $approver['status'] = 1;
                    $updated = true;
                }
            }
            if ($updated) {
                $record->approvers = json_encode($approvers);
            }
        } else {
            $record->status = 2;
            $record->cancelby = $userId;
            $record->cancel_at = now();
            $record->cancel_reason = $comments;

            $approvers = json_decode($record->approvers, true) ?? [];
            $updated = false;
            foreach ($approvers as &$approver) {
                if ($approver['approver'] == $userId || (isset($approver['sub_approver']) && is_array($approver['sub_approver']) && in_array($userId, $approver['sub_approver']))) {
                    $approver['status'] = 2;
                    $updated = true;
                }
            }
            if ($updated) {
                $record->approvers = json_encode($approvers);
            }
        }

        $record->save();

        return response()->json([
            'success' => true,
            'message' => "Discrepancy ticket has been successfully marked as {$status}."
        ]);
    }

    public function getYTD(Request $request)
    {
        $userId = Auth::id();
        $res = GetManagementReportsQuery::getYTD($userId);
        return response()->json($res);
    }

    public function fileWaiver(Request $request)
    {
        $request->validate([
            'emp_id' => 'required',
            'date' => 'required|date_format:Y-m-d',
            'reason' => 'required|string'
        ]);

        $empId = $request->input('emp_id');
        $date = $request->input('date');
        $reason = $request->input('reason');

        $userId = Auth::id();
        $subordinateIds = GetManagementReportsQuery::getSubordinateIds($userId);

        $employee = \App\Models\AccountDetailVW::where('empid', $empId)
            ->orWhere('id', $empId)
            ->first();

        if (!$employee || !in_array($employee->id, $subordinateIds)) {
            return response()->json(['success' => false, 'message' => 'Subordinate employee not found.'], 404);
        }

        $timesheet = \App\Models\Timesheet::where('idacct', $employee->id)->where('date', $date)->first();
        $idshift = $timesheet ? $timesheet->idshift : 1;

        $payPeriod = \App\Models\PayPeriod::where('period_start', '<=', $date)
            ->where('period_end', '>=', $date)
            ->first();
        $payPeriodId = $payPeriod ? $payPeriod->id : 0;

        $getApprovers = \App\Models\ApproverMatrix::getApprovers($employee);
        $approverList = $getApprovers && $getApprovers->approverList ? $getApprovers->approverList->toArray() : [];

        $approversData = [];
        foreach ($approverList as $app) {
            $status = 0;
            if ($app['approver'] == $userId || (isset($app['sub_approver']) && is_array($app['sub_approver']) && in_array($userId, $app['sub_approver']))) {
                $status = 1;
            }
            $approversData[] = [
                'approver' => $app['approver'],
                'sub_approver' => $app['sub_approver'] ?? null,
                'status' => $status
            ];
        }

        $adjustment = AppAdjustment::create([
            'docnumber' => 'WA' . $employee->id . time() . rand(1, 9),
            'idacct' => $employee->id,
            'idshift' => $idshift,
            'date' => $date,
            'stime' => '08:00:00',
            'etime' => '17:00:00',
            'hrs' => 8,
            'remarks' => $reason,
            'idpayperiod' => $payPeriodId,
            'approvers' => json_encode($approversData),
        ]);

        $adjustment->status = 1; // Approved (bypassing mass-assignment fillable protection)
        $adjustment->date_approve = now();
        $adjustment->save();

        return response()->json([
            'success' => true,
            'message' => "Waiver for {$employee->fullname} on {$date} has been successfully filed and approved."
        ]);
    }
}
