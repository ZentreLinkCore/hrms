<?php

namespace App\Domain\Handlers\tk;

use App\Domain\Handlers\Handler;
use App\Models\AppAdjustment;
use App\Models\AppChangeShift;
use App\Models\AppOvertime;
use App\Models\AppOfficialBusinessTrip;
use App\Models\AppLeave;
use App\Models\AccountDetailVW;
use Illuminate\Support\Facades\DB;
use Exception;

class ProcessTimesheetAdjustmentHandler extends Handler
{
    public static function execute($params = [])
    {
        return DB::transaction(function () use ($params) {
            $uniqueId = $params['id'] ?? null;
            $status = $params['status'] ?? null; // 1 for Approved, 2 for Rejected
            $comments = $params['comments'] ?? '';

            if (!$uniqueId) {
                throw new Exception("Adjustment ID is required.");
            }
            if ($status === null) {
                throw new Exception("Status is required.");
            }

            // Parse ID (e.g. "OT-12" -> prefix="OT", id=12)
            $parts = explode('-', $uniqueId);
            if (count($parts) !== 2) {
                throw new Exception("Invalid adjustment ID format: {$uniqueId}");
            }
            $prefix = $parts[0];
            $id = (int)$parts[1];

            // Resolve target model and update
            $type = null;
            $record = null;

            switch ($prefix) {
                case 'AA':
                    $record = AppAdjustment::findOrFail($id);
                    $type = 'Logsheet';
                    break;
                case 'CS':
                    $record = AppChangeShift::findOrFail($id);
                    $type = 'Change Shift';
                    break;
                case 'OT':
                    $record = AppOvertime::findOrFail($id);
                    $type = 'Overtime';
                    break;
                case 'OB':
                    $record = AppOfficialBusinessTrip::findOrFail($id);
                    $type = 'Official Business Trip';
                    break;
                case 'LV':
                    $record = AppLeave::findOrFail($id);
                    $type = 'Leaves';
                    break;
                default:
                    throw new Exception("Invalid adjustment ID prefix: {$prefix}");
            }

            // Update status, approval date, and comments/cancel reason
            $record->status = $status;
            $record->date_approve = now();
            $record->cancel_reason = $comments;
            $record->save();

            // Fetch employee details for formatting
            $employee = AccountDetailVW::where('id', $record->idacct)->first();

            $statusNamesMap = [
                0 => 'Pending',
                1 => 'Approved',
                2 => 'Rejected',
            ];

            return [
                'id' => $uniqueId,
                'empid' => $employee ? $employee->empid : '',
                'fullname' => $employee ? $employee->fullname : 'Employee',
                'unit' => $employee ? $employee->unit : 'Operations',
                'adjustment_type' => $type,
                'date' => $record->date,
                'details' => $record->remarks ?? '',
                'status' => $statusNamesMap[$record->status] ?? 'Pending',
                'submitted_at' => $record->created_at ? date('Y-m-d H:i:s', strtotime($record->created_at)) : '',
                'reason' => '',
                'approved_by' => 'Timekeeper Admin',
                'approved_at' => $record->date_approve ? date('Y-m-d H:i:s', strtotime($record->date_approve)) : null,
                'comments' => $record->cancel_reason ?? '',
            ];
        });
    }
}
