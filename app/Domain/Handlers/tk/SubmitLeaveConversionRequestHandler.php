<?php

namespace App\Domain\Handlers\tk;

use App\Domain\Handlers\Handler;
use App\Models\LeaveConversionRequest;
use App\Models\AccountLeave;
use App\Models\Leave;
use App\Models\Account;
use Exception;
use Illuminate\Support\Facades\DB;

class SubmitLeaveConversionRequestHandler extends Handler
{
    public static function execute($params = [])
    {
        $empid = $params['empid'];
        $leaveCode = $params['leaveType'];
        $credits = (float)$params['creditsToConvert'];
        $remarks = $params['remarks'] ?? '';

        // Find Account
        $account = Account::where('empid', $empid)->first();
        if (!$account) {
            throw new Exception("Account not found for Employee ID: {$empid}");
        }

        // Find Leave
        $leave = Leave::whereRaw("LOWER(alias) = ?", [strtolower($leaveCode)])->first();
        if (!$leave) {
            throw new Exception("Leave type not found: {$leaveCode}");
        }

        // Check if active period is open
        $period = \App\Models\LeaveConversionPeriod::orderBy('created_at', 'desc')->first();
        if (!$period || $period->status !== 'Open') {
            throw new Exception("Leave conversion period is not currently active.");
        }

        return DB::transaction(function () use ($account, $leave, $credits, $remarks, $params) {
            // Find AccountLeave and check balance
            $accountLeave = AccountLeave::where('idacct', $account->id)
                ->where('idleave', $leave->id)
                ->first();

            if (!$accountLeave) {
                throw new Exception("Leave balance details not found for {$leave->type}");
            }

            // Calculate current available balance using formula:
            // balance = entitle - (used + pending + conversion)
            $leaveCounts = \App\Models\AppLeave::where('idacct', $account->id)
                ->where('idleave', $leave->id)
                ->selectRaw('SUM(CASE WHEN `status` = 1 THEN 1 ELSE 0 END) AS used')
                ->selectRaw('SUM(CASE WHEN `status` = 0 THEN 1 ELSE 0 END) AS pending')
                ->first();

            $used = $leaveCounts ? ($leaveCounts->used ?? 0) : 0;
            $pending = $leaveCounts ? ($leaveCounts->pending ?? 0) : 0;
            $currentConversion = $accountLeave->conversion;

            $available = $accountLeave->entitle - ($used + $pending + $currentConversion);

            if ($credits > ($available - 5)) {
                throw new Exception("Insufficient leave credits. Minimum 5 days must be retained.");
            }

            // Create conversion request record
            $request = LeaveConversionRequest::create([
                'idacct' => $account->id,
                'idleave' => $leave->id,
                'credits_to_convert' => $credits,
                'daily_rate' => $params['dailyRate'],
                'gross_amount' => $params['grossAmount'],
                'deductions' => $params['deductions'],
                'net_amount' => $params['netAmount'],
                'remarks' => $remarks,
                'status' => 'Submitted',
            ]);

            // Subtract from balance by adding to the conversion column in account_leaves
            $accountLeave->conversion += $credits;
            $accountLeave->save();

            return [
                'success' => true,
                'request' => [
                    'id' => 'REQ-0' . $request->id,
                    'empid' => $account->empid,
                    'fullname' => $account->fname . ' ' . $account->lname,
                    'unit' => 'Engineering',
                    'dateSubmitted' => $request->created_at->format('Y-m-d'),
                    'creditsToConvert' => (float)$request->credits_to_convert,
                    'leaveType' => strtolower($leave->alias),
                    'dailyRate' => (float)$request->daily_rate,
                    'grossAmount' => (float)$request->gross_amount,
                    'deductions' => (float)$request->deductions,
                    'netAmount' => (float)$request->net_amount,
                    'status' => $request->status,
                    'remarks' => $request->remarks
                ]
            ];
        });
    }
}
