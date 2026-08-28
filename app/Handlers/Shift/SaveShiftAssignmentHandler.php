<?php

namespace App\Handlers\Shift;

use App\Handlers\Handler;
use App\Actions\Shift\ResolveShiftForDateAction;
use App\Actions\Shift\AssertRosterUnlockedAction;
use App\Actions\Shift\AssertRosterWritableByAction;
use App\Models\AccountDetailVW;
use App\Models\Shift;
use App\Models\RosterDraft;
use App\Models\PayPeriod;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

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

        $idacct  = $employee->id;
        $filedBy = Auth::id();

        // 1.1 Server-side guards: Authorization & Roster lock check (AC-3, AC-28)
        AssertRosterWritableByAction::execute($idacct);
        AssertRosterUnlockedAction::execute($idacct, $date);

        // 2. Resolve target shift ID
        $shiftId = self::resolveShiftId($shiftData);

        // 3. Resolve current/old shift ID (for audit)
        $oldShiftId = ResolveShiftForDateAction::execute($idacct, $date);

        // 4. Resolve pay period
        $payPeriod   = PayPeriod::where('period_start', '<=', $date)->where('period_end', '>=', $date)->first();
        $payPeriodId = $payPeriod ? $payPeriod->id : 0;

        // 5. Upsert draft — or remove it if assigning the original shift back (net zero change)
        $updatedAssignment = DB::transaction(function () use ($idacct, $filedBy, $date, $shiftId, $oldShiftId, $payPeriodId, $shiftData) {
            $existing = RosterDraft::where('idacct', $idacct)->where('date', $date)->first();

            // If reverting: new shift == the oldshiftid stored in the existing draft → remove it
            if ($existing && (int) $existing->oldshiftid === (int) $shiftId) {
                $existing->delete();
                return ['reverted' => true, 'status' => 'Draft removed — restored to original schedule'];
            }

            // Otherwise upsert the draft
            RosterDraft::where('idacct', $idacct)->where('date', $date)->delete();

            $draft = new RosterDraft();
            $draft->idacct      = $idacct;
            $draft->filed_by    = $filedBy;
            $draft->oldshiftid  = $oldShiftId;
            $draft->newshiftid  = $shiftId;
            $draft->date        = $date;
            $draft->remarks     = $shiftData['notes'] ?? 'Assigned via Duty Roster Management';
            $draft->idpayperiod = $payPeriodId;
            $draft->save();

            // Format response
            $shift  = Shift::find($shiftId);
            $isRest = ($shiftId == 1 || ($shift && stripos($shift->type, 'Rest') !== false));
            $isWfh  = (($shiftData['shiftCode'] ?? '') === 'WFH' || ($shift && stripos($shift->type, 'WFH') !== false));

            $timeRange = '08:00 AM - 05:00 PM';
            if ($shift && $shift->stime && $shift->ftime) {
                $timeRange = Carbon::parse($shift->stime)->format('h:i A') . ' - ' . Carbon::parse($shift->ftime)->format('h:i A');
            }

            return [
                'shiftName' => $isRest ? 'Rest Day' : ($shift ? $shift->type : 'Unknown'),
                'shiftCode' => $isRest ? 'REST' : ($isWfh ? 'WFH' : ($shiftData['shiftCode'] ?? 'MORN')),
                'timeRange' => $isRest ? 'Off Duty' : $timeRange,
                'location'  => $shiftData['location'] ?? ($isWfh ? 'Remote' : 'Main Office'),
                'status'    => 'Draft',
                'notes'     => $shiftData['notes'] ?? '',
                'history'   => [
                    [
                        'date'   => Carbon::now()->toDateString(),
                        'user'   => 'HR Manager',
                        'action' => 'Draft shift assigned: ' . ($isRest ? 'Rest Day' : ($shift ? $shift->type : ''))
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

        if ($shiftCode === 'REST' || stripos($shiftName, 'Rest') !== false) {
            return 1;
        }
        if ($shiftCode === 'LEAV' || stripos($shiftName, 'Leave') !== false) {
            return 1;
        }

        if (!empty($shiftName)) {
            $shift = Shift::where('type', $shiftName)->first();
            if ($shift) return $shift->id;
        }

        if ($shiftCode === 'NGHT' || stripos($shiftName, 'Night') !== false) {
            $shift = Shift::where('stime', '>=', '18:00:00')->orWhere('stime', '<', '05:00:00')->orderBy('stime', 'asc')->first();
            return $shift ? $shift->id : 42;
        }

        $shift = Shift::where('stime', '08:00:00')->first();
        return $shift ? $shift->id : 18;
    }
}
