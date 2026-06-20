<?php

namespace App\Domain\Handlers\tk;

use App\Domain\Handlers\Handler;
use App\Models\AccountDetailVW;
use App\Models\Shift;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SwapShiftHandler extends Handler
{
    public static function execute($empId1, $date1, $empId2, $date2)
    {
        // 1. Resolve both employees
        $employee1 = AccountDetailVW::where('id', $empId1)->orWhere('empid', $empId1)->first();
        $employee2 = AccountDetailVW::where('id', $empId2)->orWhere('empid', $empId2)->first();

        if (!$employee1 || !$employee2) {
            throw new \Exception("One or both employees could not be resolved.");
        }

        $idacct1 = $employee1->id;
        $idacct2 = $employee2->id;

        // 2. Resolve their current active shift IDs
        $shiftId1 = self::resolveCurrentShiftId($idacct1, $date1);
        $shiftId2 = self::resolveCurrentShiftId($idacct2, $date2);

        // Fetch shift details
        $shift1 = Shift::find($shiftId1);
        $shift2 = Shift::find($shiftId2);

        if (!$shift1 || !$shift2) {
            throw new \Exception("Could not resolve current shift details.");
        }

        // 3. Perform the swap inside a transaction
        DB::transaction(function() use ($employee1, $date1, $employee2, $date2, $shift1, $shift2) {
            // Employee 1 gets Employee 2's shift on date 1
            SaveShiftAssignmentHandler::execute($employee1->id, $date1, [
                'shiftName' => $shift2->type,
                'shiftCode' => self::getShiftCode($shift2),
                'location' => 'Main Office',
                'status' => 'Approved',
                'notes' => 'Swapped shift with ' . $employee2->fullname . ' for date ' . $date2
            ]);

            // Employee 2 gets Employee 1's shift on date 2
            SaveShiftAssignmentHandler::execute($employee2->id, $date2, [
                'shiftName' => $shift1->type,
                'shiftCode' => self::getShiftCode($shift1),
                'location' => 'Main Office',
                'status' => 'Approved',
                'notes' => 'Swapped shift with ' . $employee1->fullname . ' for date ' . $date1
            ]);
        });

        return true;
    }

    private static function resolveCurrentShiftId($idacct, $date)
    {
        // Use the resolution logic defined in SaveShiftAssignmentHandler
        $ref = new \ReflectionMethod(SaveShiftAssignmentHandler::class, 'resolveCurrentShiftId');
        $ref->setAccessible(true);
        return $ref->invoke(null, $idacct, $date);
    }

    private static function getShiftCode($shift)
    {
        $isRest = ($shift->id == 1 || stripos($shift->type, 'Rest') !== false);
        $isWfh = (stripos($shift->type, 'WFH') !== false || stripos($shift->type, 'Work From Home') !== false);

        if ($isRest) {
            return 'REST';
        }
        if ($isWfh) {
            return 'WFH';
        }

        if ($shift->stime) {
            $hour = (int) Carbon::parse($shift->stime)->format('H');
            if ($hour >= 18 || $hour < 5) {
                return 'NGHT';
            }
        }

        return 'MORN';
    }
}
