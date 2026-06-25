<?php

namespace App\Domain\Handlers\tk;

use App\Domain\Handlers\Handler;
use App\Models\LeaveConversionRequest;
use App\Models\AccountLeave;
use Exception;
use Illuminate\Support\Facades\DB;

class ProcessLeaveConversionRequestHandler extends Handler
{
    public static function execute($params = [])
    {
        $id = $params['id'];
        $status = $params['status'];
        $adminRemarks = $params['adminRemarks'] ?? '';
        $approvedBy = $params['approvedBy'] ?? 'HR Administrator';

        // Strip prefix "REQ-0" from ID if present
        $cleanId = str_replace('REQ-0', '', $id);

        $request = LeaveConversionRequest::findOrFail($cleanId);

        return DB::transaction(function () use ($request, $status, $adminRemarks, $approvedBy) {
            $oldStatus = $request->status;
            
            $request->status = $status;
            $request->admin_remarks = $adminRemarks;
            $request->approved_by = $approvedBy;

            if ($status === 'Approved') {
                $request->payment_date = date('Y-m-d', strtotime('+7 days'));
            } else if ($status === 'Paid') {
                $request->payment_date = date('Y-m-d');
            } else if ($status === 'Rejected') {
                // If rejected, refund the conversion credits back to account_leaves conversion column
                $accountLeave = AccountLeave::where('idacct', $request->idacct)
                    ->where('idleave', $request->idleave)
                    ->first();

                if ($accountLeave && $oldStatus !== 'Rejected') {
                    $accountLeave->conversion = max(0, $accountLeave->conversion - $request->credits_to_convert);
                    $accountLeave->save();
                }
            }

            $request->save();

            return [
                'success' => true,
                'request' => [
                    'id' => 'REQ-0' . $request->id,
                    'empid' => $request->account ? $request->account->empid : 'EMP-000',
                    'fullname' => $request->account ? ($request->account->fname . ' ' . $request->account->lname) : 'Unknown',
                    'unit' => 'Engineering',
                    'dateSubmitted' => $request->created_at->format('Y-m-d'),
                    'creditsToConvert' => (float)$request->credits_to_convert,
                    'leaveType' => $request->leave ? strtolower($request->leave->alias) : 'vacation',
                    'dailyRate' => (float)$request->daily_rate,
                    'grossAmount' => (float)$request->gross_amount,
                    'deductions' => (float)$request->deductions,
                    'netAmount' => (float)$request->net_amount,
                    'status' => $request->status,
                    'approvedBy' => $request->approved_by,
                    'adminRemarks' => $request->admin_remarks,
                    'paymentDate' => $request->payment_date ? \Carbon\Carbon::parse($request->payment_date)->format('Y-m-d') : null,
                    'remarks' => $request->remarks
                ]
            ];
        });
    }
}
