<?php

namespace App\Domain\Handlers\tk;

use App\Domain\Handlers\Handler;
use App\Models\AccountDetailVW;
use App\Models\TkFinalPayAudit;
use App\Models\TkFinalPayAuditTrail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class UpdateFinalPayChecklistHandler extends Handler
{
    public static function execute($params = [])
    {
        $empid = $params['empid'] ?? null;
        $checklist = $params['checklist'] ?? [];

        if (!$empid) {
            throw new \Exception("Employee ID is required.");
        }

        $account = AccountDetailVW::where('empid', $empid)->firstOrFail();

        return DB::transaction(function () use ($account, $checklist) {
            $audit = TkFinalPayAudit::updateOrCreate(
                ['account_id' => $account->id],
                [
                    'attendance_verified' => (bool)($checklist['attendanceVerified'] ?? false),
                    'leave_balances_verified' => (bool)($checklist['leaveBalancesVerified'] ?? false),
                    'missing_logs_resolved' => (bool)($checklist['missingLogsResolved'] ?? false),
                    'payroll_adjustments_reviewed' => (bool)($checklist['payrollAdjustmentsReviewed'] ?? false),
                    'employee_cleared' => (bool)($checklist['employeeCleared'] ?? false),
                    'ready_for_endorsement' => (bool)($checklist['readyForEndorsement'] ?? false),
                ]
            );

            // Log action in audit trail
            $user = Auth::check() ? (Auth::user()->fname . ' ' . Auth::user()->lname) : 'Timekeeper Admin';

            TkFinalPayAuditTrail::create([
                'account_id' => $account->id,
                'user' => $user,
                'action' => 'Updated Checklist',
                'timestamp' => now(),
                'remarks' => 'Clearance validation checks modified.',
            ]);

            return [
                'success' => true,
                'checklist' => [
                    'attendanceVerified' => (bool)$audit->attendance_verified,
                    'leaveBalancesVerified' => (bool)$audit->leave_balances_verified,
                    'missingLogsResolved' => (bool)$audit->missing_logs_resolved,
                    'payrollAdjustmentsReviewed' => (bool)$audit->payroll_adjustments_reviewed,
                    'employeeCleared' => (bool)$audit->employee_cleared,
                    'ready_for_endorsement' => (bool)$audit->ready_for_endorsement,
                ],
            ];
        });
    }
}
