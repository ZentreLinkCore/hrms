<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\AccountJob;
use App\Models\ApproverList;
use App\Models\ApproverMatrix;
use App\Models\Position;
use App\Models\Unit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ApproverMatrixSeeder extends Seeder
{
    /**
     * Seeds the approver_matrix/approver_list chain used to resolve
     * approvers for normal employee application filing (leave, OT, OBT,
     * change-shift -- see ApproverMatrix::getApprovers()/TKApplicationController),
     * not duty roster. Builds Employee -> Immediate Supervisor -> HR ->
     * Department Head, one unit at a time, only for units that have a head
     * assigned (units.idhead) -- a unit with no head has no one to fill the
     * "Immediate Supervisor" step, so it is skipped entirely.
     */
    public function run(): void
    {
        $hrApprover = Account::where('role_access', 4)->where('status', 1)->orderBy('id')->first();

        if (!$hrApprover) {
            $this->command?->warn('ApproverMatrixSeeder: no active HR account found, skipping.');
            return;
        }

        $rankAndFileLvlId = DB::table('joblvl')->where('type', 'Rank & File')->value('id') ?? 0;

        $units = Unit::where('status', 1)->where('idhead', '>', 0)->get();

        foreach ($units as $unit) {
            $posIds = Position::where('unitid', $unit->id)->where('status', 1)->pluck('id')->all();

            if (empty($posIds)) {
                continue;
            }

            // Job level this chain applies to: the most common level among
            // the unit's own filers (its head excluded, since the head is
            // the approver here, not the filer), falling back to Rank & File.
            $lvlid = AccountJob::where('unitid', $unit->id)
                ->where('idacct', '!=', $unit->idhead)
                ->whereNotNull('joblvlid')
                ->groupBy('joblvlid')
                ->orderByRaw('COUNT(*) DESC, joblvlid ASC')
                ->value('joblvlid') ?? $rankAndFileLvlId;

            $matrix = ApproverMatrix::updateOrCreate(
                ['unitid' => $unit->id],
                ['lvlid' => $lvlid, 'posid' => json_encode($posIds), 'status' => 1]
            );

            $chain = [
                1 => $unit->idhead,  // Immediate Supervisor
                2 => $hrApprover->id, // HR
            ];

            // Department Head = the parent unit's head. A top-level unit
            // (no idunder, or a parent with no head of its own) has no one
            // to fill this step, so the chain stops at HR for it.
            $parentUnit = $unit->idunder > 0 ? Unit::find($unit->idunder) : null;
            if ($parentUnit && $parentUnit->idhead > 0) {
                $chain[3] = $parentUnit->idhead; // Department Head, final approval
            }

            foreach ($chain as $sort => $idacct) {
                ApproverList::updateOrCreate(
                    ['approver_matrix_id' => $matrix->id, 'sort' => $sort],
                    ['idacct' => $idacct, 'status' => 1]
                );
            }

            // Drop any step left over from a previous run whose chain was
            // longer (e.g. the parent unit has since lost its head).
            ApproverList::where('approver_matrix_id', $matrix->id)
                ->whereNotIn('sort', array_keys($chain))
                ->delete();
        }
    }
}
