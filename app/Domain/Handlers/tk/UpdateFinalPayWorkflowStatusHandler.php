<?php

namespace App\Domain\Handlers\tk;

use App\Domain\Handlers\Handler;
use App\Models\AccountDetailVW;
use App\Models\TkFinalPayAudit;
use App\Models\TkFinalPayAuditTrail;
use App\Models\EmployeeSeparation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class UpdateFinalPayWorkflowStatusHandler extends Handler
{
    public static function execute($params = [])
    {
        $empid = $params['empid'] ?? null;
        $nextStatus = $params['nextStatus'] ?? null;
        $remarks = $params['remarks'] ?? null;

        if (!$empid) {
            throw new \Exception("Employee ID is required.");
        }

        if (!$nextStatus) {
            throw new \Exception("Target workflow status is required.");
        }

        $account = AccountDetailVW::where('empid', $empid)->firstOrFail();

        return DB::transaction(function () use ($account, $nextStatus, $remarks) {
            $audit = TkFinalPayAudit::updateOrCreate(
                ['account_id' => $account->id],
                [
                    'status' => $nextStatus,
                ]
            );

            // Log action in audit trail
            $user = Auth::check() ? (Auth::user()->fname . ' ' . Auth::user()->lname) : 'Timekeeper Admin';

            $action = 'Status Change to ' . $nextStatus;
            if ($nextStatus === 'Under Review') {
                $action = 'Submitted for Review';
            } elseif ($nextStatus === 'Validated') {
                $action = 'Validated File';
            } elseif ($nextStatus === 'Returned for Correction') {
                $action = 'Returned for Correction';
            } elseif ($nextStatus === 'Endorsed to Payroll') {
                $action = 'Endorsed to Payroll';
            }

            TkFinalPayAuditTrail::create([
                'account_id' => $account->id,
                'user' => $user,
                'action' => $action,
                'timestamp' => now(),
                'remarks' => $remarks,
            ]);

            // Advance the HR separation when TK endorses the file to Payroll
            // (Cleared → Endorsed). Don't downgrade an already-Completed separation.
            if ($nextStatus === 'Endorsed to Payroll') {
                $sep = EmployeeSeparation::where('idacct', $account->id)->latest('id')->first();
                if ($sep && in_array($sep->status, ['Approved', 'For Clearance', 'Cleared'], true)) {
                    $sep->update(['status' => 'Endorsed']);
                }
            }

            return [
                'success' => true,
                'status' => $audit->status,
                'auditLog' => [
                    'user' => $user,
                    'action' => $action,
                    'timestamp' => now()->toIso8601String(),
                    'remarks' => $remarks,
                ],
            ];
        });
    }
}
