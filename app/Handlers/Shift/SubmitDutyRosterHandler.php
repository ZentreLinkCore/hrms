<?php

namespace App\Handlers\Shift;

use App\Handlers\Handler;
use App\Models\RosterDraft;
use App\Models\AppChangeShift;
use App\Models\PayPeriod;
use App\Actions\Approver\ResolveApproverListAction;
use Illuminate\Support\Facades\DB;
use Exception;

class SubmitDutyRosterHandler extends Handler
{
    /**
     * Submit all roster drafts (from roster_draft table) for approval.
     * Moves them into app_shift as Pending (status=0), then deletes them from roster_draft.
     *
     * @param int    $filedBy
     * @param string $startDate
     * @param string $endDate
     * @return array
     * @throws Exception
     */
    public static function execute($filedBy, $startDate, $endDate)
    {
        // 1. Find all drafts filed by this manager in the date range
        $drafts = RosterDraft::where('filed_by', $filedBy)
            ->whereBetween('date', [$startDate, $endDate])
            ->get();

        if ($drafts->isEmpty()) {
            return [
                'success' => true,
                'count'   => 0,
                'message' => 'No draft schedules pending submission.'
            ];
        }

        // 2. Check if any date falls in a locked pay period
        $isLocked = PayPeriod::where(function ($q) use ($startDate, $endDate) {
            $q->where('period_start', '<=', $endDate)
              ->where('period_end', '>=', $startDate);
        })->where('tk_process_status', 1)->exists();

        if ($isLocked) {
            throw new Exception("Cannot submit roster changes for a locked pay period.");
        }

        // 3. Resolve approver matrix once for this manager
        $approverList = ResolveApproverListAction::execute($filedBy);
        $approversJson = json_encode($approverList);

        // 4. Move each draft → app_shift (Pending), then delete from roster_draft
        $insertedCount = DB::transaction(function () use ($drafts, $filedBy, $approversJson) {
            $count = 0;
            foreach ($drafts as $draft) {
                // Upsert: delete any existing app_shift record for same employee+date
                AppChangeShift::where('idacct', $draft->idacct)
                    ->where('date', $draft->date)
                    ->delete();

                $docnumber = 'CS' . $draft->idacct . time() . rand(1, 9);

                $cs = new AppChangeShift();
                $cs->docnumber   = $docnumber;
                $cs->idacct      = $draft->idacct;
                $cs->filed_by    = $filedBy;
                $cs->oldshiftid  = $draft->oldshiftid;
                $cs->newshiftid  = $draft->newshiftid;
                $cs->date        = $draft->date;
                $cs->remarks     = $draft->remarks ?? 'Submitted via Duty Roster';
                $cs->idpayperiod = $draft->idpayperiod;
                $cs->approvers   = $approversJson;
                $cs->status      = 0; // Pending approval
                $cs->date_approve = null;
                $cs->save();

                $draft->delete();
                $count++;
            }
            return $count;
        });

        return [
            'success' => true,
            'count'   => $insertedCount,
            'message' => "Successfully submitted {$insertedCount} schedule(s) for approval."
        ];
    }
}
