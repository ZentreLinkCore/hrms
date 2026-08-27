<?php

namespace App\Queries\Manager;

use App\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\AppLeave;
use App\Models\Timesheet;
use App\Queries\ManagementReports\GetManagementReportsQuery;
use Carbon\Carbon;

/**
 * GetTeamAttendanceSnapshotQuery
 *
 * Computes today's attendance bucket counts (present / late / absent / leave)
 * for every active subordinate of the authenticated manager.
 *
 * Extracted verbatim from MyTeamController::getAttendanceToday() statistics loop
 * so both the Manager Dashboard and the My Team → Attendance page share one
 * implementation and can never disagree (AC-12).
 *
 * Bucket precedence (spec §6.1 rule 3):
 *   - timesheet row with timein present + late > 0  → LATE
 *   - timesheet row with timein present + late = 0  → PRESENT
 *   - timesheet row with timein = NULL              → ABSENT
 *   - no timesheet row + approved app_leave today   → LEAVE
 *   - no timesheet row + no approved leave          → ABSENT
 *
 * A real timein always beats an approved leave (AC-8, AC-9, AC-10, AC-11).
 */
class GetTeamAttendanceSnapshotQuery extends Query
{
    /**
     * @param  array $params {
     *     user_id:  int          — the manager's account id
     *     date:     string|null  — target date (Y-m-d); defaults to Carbon::today()
     *     unit_id:  int|null     — if given, further scope to descendants of this unit only
     * }
     * @return array{total: int, present: int, late: int, absent: int, leave: int}
     */
    public static function execute($params = []): array
    {
        $userId     = (int) ($params['user_id'] ?? 0);
        $targetDate = isset($params['date']) && $params['date']
            ? $params['date']
            : Carbon::today()->toDateString();

        $managedUnitIds = GetManagementReportsQuery::getManagedUnitIds($userId);

        if (empty($managedUnitIds)) {
            return ['total' => 0, 'present' => 0, 'late' => 0, 'absent' => 0, 'leave' => 0];
        }

        // Optional per-unit scope — intersect so the manager can never see a unit they don't own (AC-17)
        if (!empty($params['unit_id']) && is_numeric($params['unit_id'])) {
            $subUnitIds = GetManagementReportsQuery::getSubUnitIds((int) $params['unit_id']);
            $managedUnitIds = array_values(array_intersect($subUnitIds, $managedUnitIds));
        }

        if (empty($managedUnitIds)) {
            return ['total' => 0, 'present' => 0, 'late' => 0, 'absent' => 0, 'leave' => 0];
        }

        // Fetch all active subordinates in scope — using the same view MyTeamController uses
        $employees = AccountDetailVW::whereIn('vw_accounts_details.unit_id', $managedUnitIds)
            ->where('vw_accounts_details.status', 1)
            ->get();

        if ($employees->isEmpty()) {
            return ['total' => 0, 'present' => 0, 'late' => 0, 'absent' => 0, 'leave' => 0];
        }

        $employeeIds = $employees->pluck('id')->toArray();

        // Keyed by idacct so we do at most two queries (no per-employee loop queries)
        $timesheets = Timesheet::whereIn('idacct', $employeeIds)
            ->where('date', $targetDate)
            ->get()
            ->keyBy('idacct');

        $leaves = AppLeave::whereIn('idacct', $employeeIds)
            ->where('date', $targetDate)
            ->where('status', 1)
            ->get()
            ->keyBy('idacct');

        $present = 0;
        $late    = 0;
        $absent  = 0;
        $leave   = 0;

        foreach ($employees as $emp) {
            $idacct = $emp->id;

            if ($timesheets->has($idacct)) {
                $ts = $timesheets->get($idacct);
                if ($ts->timein) {
                    if ($ts->late > 0) {
                        $late++;
                    } else {
                        $present++;
                    }
                } else {
                    $absent++;
                }
            } elseif ($leaves->has($idacct)) {
                $leave++;
            } else {
                $absent++;
            }
        }

        return [
            'total'   => count($employees),
            'present' => $present,
            'late'    => $late,
            'absent'  => $absent,
            'leave'   => $leave,
        ];
    }
}
