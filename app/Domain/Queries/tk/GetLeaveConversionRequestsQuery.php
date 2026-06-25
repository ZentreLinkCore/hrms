<?php

namespace App\Domain\Queries\tk;

use App\Domain\Queries\Query;
use App\Models\LeaveConversionRequest;

class GetLeaveConversionRequestsQuery extends Query
{
    public static function execute($params = [])
    {
        $query = LeaveConversionRequest::with(['account', 'leave'])->orderBy('created_at', 'desc');

        // Apply filters
        if (!empty($params['search'])) {
            $search = strtolower($params['search']);
            $query->whereHas('account', function ($q) use ($search) {
                $q->where('empid', 'like', "%{$search}%")
                  ->orWhereRaw("LOWER(CONCAT(fname, ' ', lname)) like ?", ["%{$search}%"])
                  ->orWhereRaw("LOWER(mname) like ?", ["%{$search}%"]);
            });
        }

        if (!empty($params['status']) && $params['status'] !== 'All') {
            $query->where('status', $params['status']);
        }

        if (!empty($params['leaveType']) && $params['leaveType'] !== 'All') {
            $leaveType = strtolower($params['leaveType']);
            $query->whereHas('leave', function ($q) use ($leaveType) {
                $q->whereRaw("LOWER(alias) = ?", [$leaveType]);
            });
        }

        $requests = $query->get();

        return $requests->map(function ($req) {
            return [
                'id' => 'REQ-0' . $req->id,
                'empid' => $req->account ? $req->account->empid : 'EMP-000',
                'fullname' => $req->account ? ($req->account->fname . ' ' . $req->account->lname) : 'Unknown Employee',
                'unit' => 'Engineering', 
                'dateSubmitted' => $req->created_at->format('Y-m-d'),
                'creditsToConvert' => (float)$req->credits_to_convert,
                'leaveType' => $req->leave ? strtolower($req->leave->alias) : 'vacation',
                'dailyRate' => (float)$req->daily_rate,
                'grossAmount' => (float)$req->gross_amount,
                'deductions' => (float)$req->deductions,
                'netAmount' => (float)$req->net_amount,
                'status' => $req->status,
                'approvedBy' => $req->approved_by,
                'adminRemarks' => $req->admin_remarks,
                'paymentDate' => $req->payment_date ? $req->payment_date->format('Y-m-d') : null,
                'remarks' => $req->remarks
            ];
        });
    }
}
