<?php

namespace App\Queries\Hr;

use App\Queries\Query;
use App\Models\Unit;
use App\Models\Position;
use App\Models\AppLeave;
use App\Models\Leave;
use App\Models\ActivityorEvents;
use App\Models\TransLog;
use App\Models\EmployeeMasterlist;
use App\Queries\Timesheet\GetDailyMonitoringDashboardQuery;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Exception;

class GetHrDashboardQuery extends Query
{
    /**
     * Execute the HR Dashboard aggregation query.
     * Composes existing queries and aggregates real metrics across units, positions, leaves, and activity events.
     *
     * @param array $params
     * @return array
     */
    public static function execute($params = []): array
    {
        $today = Carbon::today();
        $currentYear = (int) $today->year;

        // Resolve available years with historical hiring data
        $dbYears = DB::table('vw_accounts_details')
            ->whereNotNull('hire_date')
            ->where('status', 1)
            ->selectRaw('DISTINCT YEAR(hire_date) as yr')
            ->orderBy('yr', 'desc')
            ->pluck('yr')
            ->map(fn($y) => (int)$y)
            ->toArray();

        if (!in_array($currentYear, $dbYears)) {
            array_unshift($dbYears, $currentYear);
        }
        $availableYears = array_values(array_unique($dbYears));
        rsort($availableYears);

        $selectedYear = isset($params['year']) && is_numeric($params['year'])
            ? (int) $params['year']
            : $currentYear;

        // ── 1. Headcount & KPI Metrics ─────────────────────────────────────
        $totalEmployees = (int) DB::table('vw_accounts_details')
            ->where('status', 1)
            ->count();

        $activePositionSlots = (int) DB::table('positions')
            ->where('status', 1)
            ->count();

        $pendingLeavesCount = (int) DB::table('app_leave')
            ->where('status', 0)
            ->count();

        // Attendance rate: composed from GetDailyMonitoringDashboardQuery (Decision 1)
        $attendanceRate = 0.0;
        try {
            $monitoringResult = GetDailyMonitoringDashboardQuery::execute(['date' => $today->format('Y-m-d')]);
            $stats = $monitoringResult['stats'] ?? [];
            if (isset($stats['checkedInRate'])) {
                $attendanceRate = round((float) $stats['checkedInRate'], 1);
            } elseif (!empty($stats['headcount']) && $stats['headcount'] > 0 && isset($stats['present'])) {
                $attendanceRate = round(((float) $stats['present'] / (float) $stats['headcount']) * 100, 1);
            } else {
                $attendanceRate = 0.0;
            }
        } catch (Exception $e) {
            $attendanceRate = 0.0;
        }

        // New Hires (Filtered by selected year)
        $newHiresYtd = (int) DB::table('vw_accounts_details')
            ->where('status', 1)
            ->whereYear('hire_date', $selectedYear)
            ->count();

        // YoY Growth: comparing active hires in selected year vs prior year
        $previousYearHires = (int) DB::table('vw_accounts_details')
            ->where('status', 1)
            ->whereYear('hire_date', $selectedYear - 1)
            ->count();

        $growthYoy = 0.0;
        if ($previousYearHires > 0) {
            $growthYoy = round((($newHiresYtd - $previousYearHires) / $previousYearHires) * 100, 1);
        } elseif ($newHiresYtd > 0) {
            $growthYoy = 100.0;
        }

        // ── 2. Headcount Trend (12 Months for selected year) ───────────────
        $headcountChart = self::buildHeadcountChart($selectedYear);

        // ── 3. Department Snapshot ─────────────────────────────────────────
        $departments = self::buildDepartmentSnapshot();

        // ── 4. Pending Leaves (Top 5 Urgent) ───────────────────────────────
        $pendingLeaves = self::buildPendingLeaves();

        // ── 5. Operational Action Alerts (Decision 3) ──────────────────────
        $alerts = self::buildAlertsSummary($today);

        // ── 6. Upcoming Events (ActivityorEvents) ──────────────────────────
        $upcomingEvents = self::buildUpcomingEvents($today);

        // ── 7. Recent HR Activity (TransLog) ───────────────────────────────
        $activities = self::buildRecentActivity();

        return [
            'selectedYear'    => $selectedYear,
            'availableYears'  => $availableYears,
            'formattedPeriod' => $today->format('M d') . ' – ' . $today->copy()->endOfMonth()->format('M d, Y'),
            'metrics' => [
                'totalEmployees'      => $totalEmployees,
                'activePositionSlots' => $activePositionSlots,
                'pendingLeaves'       => $pendingLeavesCount,
                'attendanceRate'      => $attendanceRate,
                'newHiresYtd'         => $newHiresYtd,
                'growthYoy'           => $growthYoy,
            ],
            'alerts'         => $alerts,
            'headcountChart' => $headcountChart,
            'departments'    => $departments,
            'pendingLeaves'  => $pendingLeaves,
            'activities'     => $activities,
            'upcomingEvents' => $upcomingEvents,
        ];
    }

    /**
     * Build 12-month net cumulative headcount series based on real hire dates for target year.
     */
    private static function buildHeadcountChart(int $year): array
    {
        $points = [];
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        for ($i = 1; $i <= 12; $i++) {
            $monthEnd = Carbon::create($year, $i, 1)->endOfMonth()->format('Y-m-d');
            $count = (int) DB::table('vw_accounts_details')
                ->where('status', 1)
                ->where('hire_date', '<=', $monthEnd)
                ->count();

            $points[] = [
                'month' => $months[$i - 1],
                'value' => $count,
            ];
        }

        return $points;
    }

    /**
     * Build Department distribution snapshot with headcount and open position slots.
     */
    private static function buildDepartmentSnapshot(): array
    {
        try {
            $units = DB::table('units')
                ->where('units.status', 1)
                ->where('units.id', '<>', 1)
                ->select(
                    'units.id',
                    'units.name',
                    DB::raw('(SELECT COUNT(vw.id) FROM vw_accounts_details AS vw WHERE vw.unit_id = units.id AND vw.status = 1) AS headcount'),
                    DB::raw('(SELECT COUNT(pos.id) FROM positions AS pos WHERE pos.unitid = units.id AND pos.status = 1) AS open_roles')
                )
                ->orderBy('headcount', 'desc')
                ->limit(8)
                ->get();

            $departments = [];
            foreach ($units as $u) {
                $departments[] = [
                    'id'        => (int) $u->id,
                    'name'      => $u->name,
                    'headcount' => (int) $u->headcount,
                    'openRoles' => (int) $u->open_roles,
                ];
            }

            return $departments;
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Build list of pending leave requests awaiting approval.
     */
    private static function buildPendingLeaves(): array
    {
        try {
            $leaves = DB::table('app_leave')
                ->leftJoin('vw_accounts_details', 'app_leave.idacct', '=', 'vw_accounts_details.id')
                ->leftJoin('leaves', 'app_leave.idleave', '=', 'leaves.id')
                ->where('app_leave.status', 0)
                ->select(
                    'app_leave.id',
                    'app_leave.date',
                    'app_leave.days',
                    'app_leave.hrs',
                    'app_leave.status',
                    'app_leave.created_at',
                    'vw_accounts_details.fullname as employee_name',
                    'vw_accounts_details.unit as department_name',
                    'leaves.type as leave_type'
                )
                ->orderBy('app_leave.date', 'asc')
                ->limit(6)
                ->get();

            $result = [];
            foreach ($leaves as $l) {
                $dateStr = $l->date ? Carbon::parse($l->date)->format('M d, Y') : 'Pending Date';
                $days = (float) ($l->days ?: 1);
                $hrs  = (float) ($l->hrs ?: ($days * 8));

                $result[] = [
                    'id'           => (int) $l->id,
                    'employeeName' => $l->employee_name ?: 'Employee #' . $l->id,
                    'department'   => $l->department_name ?: 'General Operations',
                    'leaveType'    => $l->leave_type ?: 'Leave Application',
                    'date'         => $dateStr,
                    'duration'     => $days . ' day' . ($days != 1 ? 's' : '') . ' (' . number_format($hrs, 1) . ' hrs)',
                    'status'       => (int) $l->status,
                ];
            }

            return $result;
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Build Operational Action Alerts summary (Decision 3).
     */
    private static function buildAlertsSummary(Carbon $today): array
    {
        // 1. Overdue leaves (>3 days pending)
        $threeDaysAgo = $today->copy()->subDays(3)->startOfDay();
        $overdueLeaves = 0;
        try {
            $overdueLeaves = (int) DB::table('app_leave')
                ->where('status', 0)
                ->where('created_at', '<=', $threeDaysAgo)
                ->count();
        } catch (Exception $e) {
            $overdueLeaves = 0;
        }

        // 2. Upcoming regularizations (next 7 days)
        $sevenDaysAhead = $today->copy()->addDays(7)->endOfDay();
        $upcomingRegs = 0;
        try {
            $upcomingRegs = (int) DB::table('vw_accounts_details')
                ->where('status', 1)
                ->whereNotNull('regular_date')
                ->whereBetween('regular_date', [$today->format('Y-m-d'), $sevenDaysAhead->format('Y-m-d')])
                ->count();
        } catch (Exception $e) {
            $upcomingRegs = 0;
        }

        // 3. Upcoming company events (next 48 hours)
        $twoDaysAhead = $today->copy()->addDays(2)->endOfDay();
        $upcomingEventsCount = 0;
        try {
            $upcomingEventsCount = (int) DB::table('activity_event')
                ->whereBetween('start_date', [$today->format('Y-m-d'), $twoDaysAhead->format('Y-m-d')])
                ->count();
        } catch (Exception $e) {
            $upcomingEventsCount = 0;
        }

        $hasAlerts = ($overdueLeaves > 0 || $upcomingRegs > 0 || $upcomingEventsCount > 0);

        return [
            'hasAlerts'                     => $hasAlerts,
            'overdueLeaveCount'             => $overdueLeaves,
            'upcomingRegularizationCount'   => $upcomingRegs,
            'upcomingEventCount'            => $upcomingEventsCount,
        ];
    }

    /**
     * Build upcoming company events list from ActivityorEvents model.
     */
    private static function buildUpcomingEvents(Carbon $today): array
    {
        try {
            $events = DB::table('activity_event')
                ->where('start_date', '>=', $today->format('Y-m-d'))
                ->orderBy('start_date', 'asc')
                ->limit(4)
                ->get();

            $result = [];
            foreach ($events as $e) {
                $startCarbon = Carbon::parse($e->start_date);
                $timeLabel = $e->time_start 
                    ? Carbon::parse($e->time_start)->format('g:i A')
                    : $startCarbon->format('g:i A');

                if ($startCarbon->isToday()) {
                    $timeDisplay = 'Today, ' . $timeLabel;
                } elseif ($startCarbon->isTomorrow()) {
                    $timeDisplay = 'Tomorrow, ' . $timeLabel;
                } else {
                    $timeDisplay = $startCarbon->format('M d, Y') . ' &middot; ' . $timeLabel;
                }

                $result[] = [
                    'id'       => (int) $e->id,
                    'title'    => $e->title,
                    'time'     => $timeDisplay,
                    'type'     => $e->organizer ?: 'company',
                    'date'     => $startCarbon->format('M d, Y'),
                    'location' => $e->location ?: 'Company Premises',
                ];
            }

            return $result;
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Build Recent Activity feed from TransLog model.
     */
    private static function buildRecentActivity(): array
    {
        try {
            $hrModules = [
                TransLog::MODULE_HR_ACCESS,
                TransLog::MODULE_LEAVE_RECORDS,
                TransLog::MODULE_ADMIN_ACCESS,
                'HR Access',
                'Leave Records',
                'Employees',
                'Masterlist',
                'Business Units',
                'Company Events',
            ];

            $logs = DB::table('translog')
                ->leftJoin('accounts', 'translog.createdby', '=', 'accounts.id')
                ->whereIn('translog.module', $hrModules)
                ->orWhere(function ($q) {
                    $q->whereNull('translog.module')
                      ->orWhere('translog.module', '');
                })
                ->select(
                    'translog.id',
                    'translog.module',
                    'translog.action',
                    'translog.action_type',
                    'translog.created_at',
                    'accounts.fname',
                    'accounts.lname',
                    DB::raw("CONCAT(accounts.fname, ' ', accounts.lname) AS actor_name")
                )
                ->orderBy('translog.created_at', 'desc')
                ->limit(6)
                ->get();

            $result = [];
            foreach ($logs as $log) {
                $name = trim($log->actor_name ?: 'HR Officer');
                if (empty($name)) $name = 'HR System';

                $words = explode(' ', $name);
                $avatar = '';
                if (count($words) >= 2) {
                    $avatar = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
                } else {
                    $avatar = strtoupper(substr($name, 0, 2));
                }

                $timeAgo = $log->created_at ? Carbon::parse($log->created_at)->diffForHumans() : 'Recently';

                $category = 'updates';
                $icon = 'edit';
                $color = 'emerald';

                $actionLower = strtolower($log->action ?: '');
                $moduleLower = strtolower($log->module ?: '');

                if (str_contains($actionLower, 'leave') || str_contains($moduleLower, 'leave')) {
                    $category = 'leaves';
                    $icon = 'clock';
                    $color = 'amber';
                } elseif (str_contains($actionLower, 'hire') || str_contains($actionLower, 'onboard') || str_contains($actionLower, 'employee')) {
                    $category = 'hiring';
                    $icon = 'user-plus';
                    $color = 'teal';
                } elseif ($log->action_type === TransLog::ACTION_INSERT) {
                    $icon = 'check';
                    $color = 'emerald';
                }

                $result[] = [
                    'id'          => (int) $log->id,
                    'type'        => 'hr_log',
                    'user'        => [
                        'name'   => $name,
                        'avatar' => $avatar,
                        'role'   => 'HR Operations',
                    ],
                    'action'      => $log->action ?: 'Record update logged',
                    'description' => $log->module ?: 'HR Access',
                    'time'        => $timeAgo,
                    'icon'        => $icon,
                    'color'       => $color,
                    'category'    => $category,
                ];
            }

            return $result;
        } catch (Exception $e) {
            return [];
        }
    }
}
