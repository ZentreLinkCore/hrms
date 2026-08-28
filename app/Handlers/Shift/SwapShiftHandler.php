<?php

namespace App\Handlers\Shift;

use App\Handlers\Handler;
use App\Actions\Shift\ResolveShiftForDateAction;
use App\Actions\Shift\AssertRosterUnlockedAction;
use App\Actions\Shift\AssertRosterWritableByAction;
use App\Models\AccountDetailVW;
use App\Models\RosterDraft;
use App\Models\PayPeriod;
use Illuminate\Support\Facades\Auth;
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

        $idacct1 = (int) $employee1->id;
        $idacct2 = (int) $employee2->id;

        if ($idacct1 === $idacct2 && $date1 === $date2) {
            return true;
        }

        // 1.1 Server-side guards: Authorization & Roster lock check for BOTH sides (AC-6, AC-28)
        AssertRosterWritableByAction::execute($idacct1);
        AssertRosterWritableByAction::execute($idacct2);
        AssertRosterUnlockedAction::execute($idacct1, $date1);
        AssertRosterUnlockedAction::execute($idacct2, $date2);

        // 2. Resolve effective shift IDs (Draft/Pending/Approved — mirrors what the grid shows)
        $shiftId1 = ResolveShiftForDateAction::execute($idacct1, $date1);
        $shiftId2 = ResolveShiftForDateAction::execute($idacct2, $date2);

        if (!$shiftId1 || !$shiftId2) {
            throw new \Exception("Could not resolve current shift for one or both employees.");
        }

        if ((int) $shiftId1 === (int) $shiftId2 && $date1 === $date2) {
            return true;
        }

        $filedBy = Auth::id() ?: 1;

        // 3. Resolve pay periods
        $pp1 = PayPeriod::where('period_start', '<=', $date1)->where('period_end', '>=', $date1)->first();
        $pp2 = PayPeriod::where('period_start', '<=', $date2)->where('period_end', '>=', $date2)->first();

        // 4. Write swapped records to roster_draft (not app_shift — drafts stay separate)
        DB::transaction(function () use (
            $idacct1, $date1, $shiftId1, $shiftId2, $pp1,
            $idacct2, $date2, $pp2, $filedBy,
            $employee1, $employee2
        ) {
            // --- Employee 1 slot ---
            $existing1 = RosterDraft::where('idacct', $idacct1)->where('date', $date1)->first();
            if ($existing1 && (int) $existing1->oldshiftid === (int) $shiftId2) {
                // Reverting to original — remove draft, no net change
                $existing1->delete();
            } else {
                RosterDraft::where('idacct', $idacct1)->where('date', $date1)->delete();
                $r1 = new RosterDraft();
                $r1->idacct      = $idacct1;
                $r1->filed_by    = $filedBy;
                $r1->oldshiftid  = $shiftId1;
                $r1->newshiftid  = $shiftId2;
                $r1->date        = $date1;
                $r1->remarks     = 'Swapped with ' . ($employee2->fullname ?? $employee2->id) . ' (their date: ' . $date2 . ')';
                $r1->idpayperiod = $pp1 ? $pp1->id : 0;
                $r1->save();
            }

            // --- Employee 2 slot ---
            $existing2 = RosterDraft::where('idacct', $idacct2)->where('date', $date2)->first();
            if ($existing2 && (int) $existing2->oldshiftid === (int) $shiftId1) {
                // Reverting to original — remove draft, no net change
                $existing2->delete();
            } else {
                RosterDraft::where('idacct', $idacct2)->where('date', $date2)->delete();
                $r2 = new RosterDraft();
                $r2->idacct      = $idacct2;
                $r2->filed_by    = $filedBy;
                $r2->oldshiftid  = $shiftId2;
                $r2->newshiftid  = $shiftId1;
                $r2->date        = $date2;
                $r2->remarks     = 'Swapped with ' . ($employee1->fullname ?? $employee1->id) . ' (their date: ' . $date1 . ')';
                $r2->idpayperiod = $pp2 ? $pp2->id : 0;
                $r2->save();
            }
        });

        return true;
    }
}
