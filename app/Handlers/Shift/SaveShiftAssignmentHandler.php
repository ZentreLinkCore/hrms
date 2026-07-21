<?php

namespace App\Handlers\Shift;

use App\Handlers\Handler;
use App\Actions\Shift\ResolveShiftForDateAction;
use App\Models\AccountDetailVW;
use App\Models\Shift;
use App\Models\AppChangeShift;
use App\Models\Timesheet;
use App\Models\PayPeriod;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SaveShiftAssignmentHandler extends Handler
{
    public static function execute($employeeId, $date, $shiftData)
    {
        // 1. Resolve employee
        $employee = AccountDetailVW::where('id', $employeeId)
            ->orWhere('empid', $employeeId)
            ->first();

        if (!$employee) {
            throw new \Exception("Employee not found with ID/EMPID: " . $employeeId);
        }

        $idacct = $employee->id;

        // 2. Resolve target shift ID
        $shiftId = self::resolveShiftId($shiftData);

        // 3. Resolve current/old shift ID (for audit log / app_shift)
        $oldShiftId = ResolveShiftForDateAction::execute($idacct, $date);

        // 4. Resolve pay period
        $payPeriod = PayPeriod::where('period_start', '<=', $date)
            ->where('period_end', '>=', $date)
            ->first();
        $payPeriodId = $payPeriod ? $payPeriod->id : 0;

        // 5. Update/Save using DB Transaction
        $updatedAssignment = DB::transaction(function() use ($idacct, $date, $shiftId, $oldShiftId, $payPeriodId, $shiftData) {
            // Delete any existing app_shift records on this day for this employee to clean up overrides
            AppChangeShift::where('idacct', $idacct)->where('date', $date)->delete();

            // Create approved shift override record in app_shift
            $docnumber = "CS" . $idacct . time() . rand(1, 9);
            
            $changeShift = new AppChangeShift();
            $changeShift->docnumber = $docnumber;
            $changeShift->idacct = $idacct;
            $changeShift->oldshiftid = $oldShiftId;
            $changeShift->newshiftid = $shiftId;
            $changeShift->date = $date;
            $changeShift->remarks = $shiftData['notes'] ?? 'Assigned via Duty Roster Management';
            $changeShift->idpayperiod = $payPeriodId;
            $changeShift->approvers = json_encode([]);
            $changeShift->status = 1; // Approved
            $changeShift->date_approve = Carbon::now()->toDateString();
            $changeShift->save();

            // Also create/update the timesheet record with the new shift ID
            Timesheet::updateOrCreate(
                ['idacct' => $idacct, 'date' => $date],
                [
                    'idshift' => $shiftId,
                    'day' => Carbon::parse($date)->format('l')
                ]
            );

            // Fetch the updated shift to format it for response
            $shift = Shift::find($shiftId);
            
            $isRest = ($shiftId == 1 || stripos($shift->type, 'Rest') !== false);
            $isWfh = (($shiftData['shiftCode'] ?? '') === 'WFH' || stripos($shift->type, 'WFH') !== false);

            $timeRange = '08:00 AM - 05:00 PM';
            if ($shift->stime && $shift->ftime) {
                $timeRange = Carbon::parse($shift->stime)->format('h:i A') . ' - ' . Carbon::parse($shift->ftime)->format('h:i A');
            }

            return [
                'shiftName' => $isRest ? 'Rest Day' : $shift->type,
                'shiftCode' => $isRest ? 'REST' : ($isWfh ? 'WFH' : ($shiftData['shiftCode'] ?? 'MORN')),
                'timeRange' => $isRest ? 'Off Duty' : $timeRange,
                'location' => $shiftData['location'] ?? ($isWfh ? 'Remote' : 'Main Office'),
                'status' => $isRest ? 'Rest Day' : ($shiftData['status'] ?? 'Approved'),
                'supervisor' => $shiftData['supervisor'] ?? 'James Harrison',
                'notes' => $shiftData['notes'] ?? '',
                'history' => [
                    [
                        'date' => Carbon::now()->toDateString(),
                        'user' => 'HR Manager',
                        'action' => 'Modified shift to ' . ($isRest ? 'Rest Day' : $shift->type)
                    ]
                ]
            ];
        });

        return $updatedAssignment;
    }

    private static function resolveShiftId($shiftData)
    {
        $shiftName = $shiftData['shiftName'] ?? '';
        $shiftCode = $shiftData['shiftCode'] ?? '';

        // If Rest Day or Leave -> ID 1
        if ($shiftCode === 'REST' || stripos($shiftName, 'Rest') !== false) {
            return 1;
        }
        if ($shiftCode === 'LEAV' || stripos($shiftName, 'Leave') !== false) {
            return 1;
        }

        // Try to find shift by name
        if (!empty($shiftName)) {
            $shift = Shift::where('type', $shiftName)->first();
            if ($shift) {
                return $shift->id;
            }
        }

        // Try to find shift by keyword / typical work hours
        if ($shiftCode === 'NGHT' || stripos($shiftName, 'Night') !== false) {
            // Find night shifts (starting around 10:00 PM / 22:00:00 or similar)
            $shift = Shift::where('stime', '>=', '18:00:00')->orWhere('stime', '<', '05:00:00')->orderBy('stime', 'asc')->first();
            return $shift ? $shift->id : 42; // OP 8:00PM - 4:00AM
        }

        // Default to Morning/Regular work shift (typical 8:00 AM)
        $shift = Shift::where('stime', '08:00:00')->first();
        return $shift ? $shift->id : 18; // OP 8:00AM - 4:00PM
    }

}
