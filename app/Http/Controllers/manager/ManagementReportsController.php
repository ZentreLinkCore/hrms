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
}
