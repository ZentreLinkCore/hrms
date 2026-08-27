<?php

namespace App\Queries\Manager;

use App\Queries\Query;
use App\Queries\ManagementReports\GetManagementReportsQuery;
use App\Queries\PayPeriod\HandlePayPeriodQuery;
use App\Queries\ChangeShift\HandleChangeShiftQuery;
use App\Queries\AttendanceAdjustment\HandleAttendanceAdjustmentQuery;
use App\Queries\Overtime\HandleOvertimeQuery;
use App\Queries\OfficialBusinessTrip\HandleOfficialBusinessTripQuery;
use App\Queries\Leave\HandleLeavesQuery;
use App\Queries\Employee\GetAnnouncementsQuery;
use App\Models\AppChangeShift;
use App\Models\AppAdjustment;
use App\Models\AppOvertime;
use App\Models\AppOfficialBusinessTrip;
use App\Models\AppLeave;
use App\Models\Holiday;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Exception;

/**
 * GetManagerDashboardQuery
 *
 * Orchestrates all first-paint data for the Manager Dashboard summary endpoint.
 * This query owns no scoping or bucket logic of its own — it composes existing
 * queries, each of which is authoritative for its domain.
 *
 * Composition order (spec §4.1):
 *   1. Resolve auth user + current pay period
 *   2. Resolve managed unit IDs (early-return on empty → AC-3)
 *   3. Pending approvals  — five Handle*Query::pendingApproval() reads, merged (AC-4, AC-5)
 *   4. Attendance snapshot — GetTeamAttendanceSnapshotQuery (AC-8–AC-12)
 *   5. Approval stats (approved/declined counts for the current period)
 *   6. Departments dropdown — getManagedDepartments()
 *   7. Upcoming holidays
 *   8. Announcements — GetAnnouncementsQuery
 */
class GetManagerDashboardQuery extends Query
{
    /**
     * @param  array $params {
     *     date:    string|null  — target date for attendance snapshot (Y-m-d)
     *     unit_id: mixed|null   — scope to a sub-unit (validated upstream)
     * }
     */
    public static function execute($params = []): array
    {
        $userId = Auth::id();
        $today  = Carbon::today()->toDateString();

        // ── 1. Current pay period ─────────────────────────────────────────────
        $periodModel = HandlePayPeriodQuery::current_payperiod($params);

        if (!$periodModel) {
            // AC-13: no period → return a clean zero-payload, never a 404/500
            return self::emptyPayload(
                $userId,
                $params,
                null,
                'No active cutoff period configured'
            );
        }

        $period = [
            'id'           => $periodModel->id,
            'period_start' => $periodModel->period_start,
            'period_end'   => $periodModel->period_end,
            'formatted'    => Carbon::parse($periodModel->period_start)->format('M d')
                . ' – '
                . Carbon::parse($periodModel->period_end)->format('M d, Y'),
        ];

        // ── 2. Managed unit scope ─────────────────────────────────────────────
        $managedUnitIds = GetManagementReportsQuery::getManagedUnitIds($userId);

        if (empty($managedUnitIds)) {
            // AC-3: no team → clean zero-payload, never another manager's data
            return self::emptyPayload($userId, $params, $period, null);
        }

        $subordinateIds = GetManagementReportsQuery::getSubordinateIds($userId);
        $teamSize       = count($subordinateIds);

        // ── 3. Pending approvals ───────────────────────────────────────────────
        // Mirrors ApprovalRequestController::index() exactly — same five queries,
        // same merge, so dashboard counts and inbox counts cannot disagree.
        $pendingRaw = collect([
            HandleChangeShiftQuery::pendingApproval($period, false),
            HandleAttendanceAdjustmentQuery::pendingApproval($period),
            HandleOvertimeQuery::pendingApproval($period),
            HandleOfficialBusinessTripQuery::pendingApproval($period),
            HandleLeavesQuery::pendingApproval($period),
        ])->flatten(1);

        // Sort by date descending; slice to top 8 for the widget
        $sortedApprovals = $pendingRaw
            ->filter(fn($item) => is_object($item) || is_array($item))
            ->sortByDesc(fn($item) => is_object($item) ? ($item->date ?? '') : ($item['date'] ?? ''))
            ->values();

        // Full actionable count (pending === 1 means it's the manager's turn — AC-5)
        $pendingActionableCount = $sortedApprovals->filter(function ($item) {
            $pending = is_object($item) ? ($item->pending ?? 0) : ($item['pending'] ?? 0);
            return (int) $pending === 1;
        })->count();

        // Top 8 for the widget display
        $approvals = $sortedApprovals->take(8)->values()->toArray();

        // ── 4. Attendance snapshot ─────────────────────────────────────────────
        $targetDate = isset($params['date']) && $params['date'] ? $params['date'] : $today;
        $snapshot   = GetTeamAttendanceSnapshotQuery::execute([
            'user_id' => $userId,
            'date'    => $targetDate,
            'unit_id' => $params['unit_id'] ?? null,
        ]);

        // ── 5. Approval stats (approved / declined this period) ────────────────
        [$approved, $declined] = self::buildApprovalStats(
            $subordinateIds,
            $period['period_start'],
            $period['period_end']
        );

        // ── 6. Departments dropdown ────────────────────────────────────────────
        $departments = GetManagementReportsQuery::getManagedDepartments($userId);

        // ── 7. Upcoming holidays ───────────────────────────────────────────────
        $holidays = self::buildHolidays($today);

        // ── 8. Announcements ──────────────────────────────────────────────────
        try {
            $announcements = GetAnnouncementsQuery::execute(['user' => Auth::user()]);
            $announcements = is_array($announcements)
                ? $announcements
                : $announcements->toArray();
        } catch (Exception $e) {
            $announcements = [];
        }

        return [
            'period'           => $period,
            'period_notice'    => null,
            'metrics'          => [
                'teamSize'      => $teamSize,
                'approvalStats' => [
                    'pending'  => $pendingActionableCount,
                    'approved' => $approved,
                    'declined' => $declined,
                ],
            ],
            'attendance'       => $snapshot,
            'pendingApprovals' => $approvals,
            'departments'      => array_values($departments),
            'holidays'         => $holidays,
            'announcements'    => $announcements,
            'lastUpdated'      => Carbon::now()->toDateTimeString(),
        ];
    }

    // ── Private helpers ───────────────────────────────────────────────────────

    /**
     * Count approved and declined applications for all subordinates in the current period.
     * Groups by status: 1 = approved, 2 = declined.
     */
    private static function buildApprovalStats(array $subordinateIds, string $start, string $end): array
    {
        if (empty($subordinateIds)) {
            return [0, 0];
        }

        $approved = 0;
        $declined = 0;

        $tables = [
            'app_leave'    => AppLeave::class,
            'app_shift'    => AppChangeShift::class,
            'app_overtime' => AppOvertime::class,
            'app_obt'      => AppOfficialBusinessTrip::class,
            'app_adjustment' => AppAdjustment::class,
        ];

        foreach ($tables as $model) {
            $rows = $model::whereIn('idacct', $subordinateIds)
                ->whereBetween('date', [$start, $end])
                ->whereIn('status', [1, 2])
                ->selectRaw('status, COUNT(*) as cnt')
                ->groupBy('status')
                ->get();

            foreach ($rows as $row) {
                if ((int) $row->status === 1) {
                    $approved += (int) $row->cnt;
                } elseif ((int) $row->status === 2) {
                    $declined += (int) $row->cnt;
                }
            }
        }

        return [$approved, $declined];
    }

    /**
     * Build upcoming holidays in the spec-defined shape.
     * Replicates GetEmployeeDashboardQuery::buildUpcomingHolidays() exactly.
     */
    private static function buildHolidays(string $today): array
    {
        $monthStart = date('Y-m-01', strtotime($today));
        $monthEnd   = date('Y-m-t', strtotime($today));

        $holidays = Holiday::select('id', 'name', 'date', 'idtype')
            ->whereBetween('date', [$monthStart, $monthEnd])
            ->orderBy('date', 'asc')
            ->get();

        // Fallback: next 3 upcoming holidays across any future date
        if ($holidays->isEmpty()) {
            $holidays = Holiday::select('id', 'name', 'date', 'idtype')
                ->where('date', '>=', $today)
                ->orderBy('date', 'asc')
                ->limit(3)
                ->get();
        }

        $list = [];
        foreach ($holidays as $h) {
            $timestamp     = strtotime($h->date);
            $cleanDate     = date('Y-m-d', $timestamp);
            $formattedDate = date('M d, Y', $timestamp);
            $daysAway      = (int) round((strtotime($cleanDate) - strtotime($today)) / (60 * 60 * 24));
            $type          = ((int) $h->idtype === 1) ? 'Regular' : 'Special Non-Working';

            $list[] = [
                'id'             => (int) $h->id,
                'name'           => (string) $h->name,
                'date'           => $cleanDate,
                'formatted_date' => $formattedDate,
                'type'           => $type,
                'days_away'      => $daysAway,
            ];
        }

        return $list;
    }

    /**
     * AC-3 / AC-13: Return a structurally complete zero-team or no-period payload.
     * Never returns another manager's data. Never a 404 or 500.
     */
    private static function emptyPayload(
        int     $userId,
        array   $params,
        ?array  $period,
        ?string $periodNotice
    ): array {
        $today     = Carbon::today()->toDateString();
        $holidays  = self::buildHolidays($today);

        try {
            $announcements = GetAnnouncementsQuery::execute(['user' => Auth::user()]);
            $announcements = is_array($announcements)
                ? $announcements
                : $announcements->toArray();
        } catch (Exception $e) {
            $announcements = [];
        }

        return [
            'period'        => $period,
            'period_notice' => $periodNotice,
            'metrics'       => [
                'teamSize'      => 0,
                'approvalStats' => ['pending' => 0, 'approved' => 0, 'declined' => 0],
            ],
            'attendance'       => ['total' => 0, 'present' => 0, 'late' => 0, 'absent' => 0, 'leave' => 0],
            'pendingApprovals' => [],
            'departments'      => [],
            'holidays'         => $holidays,
            'announcements'    => $announcements,
            'lastUpdated'      => Carbon::now()->toDateTimeString(),
        ];
    }
}
