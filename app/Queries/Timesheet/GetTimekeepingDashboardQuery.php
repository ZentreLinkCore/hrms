<?php

namespace App\Queries\Timesheet;

use App\Queries\Query;
use App\Queries\PayPeriod\HandlePayPeriodQuery;
use App\Queries\Holiday\GetHolidaysQuery;
use App\Queries\TransactionLog\GetTransactionLogsQuery;
use App\Queries\Shift\GetDutyRosterQuery;
use App\Models\Holiday;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class GetTimekeepingDashboardQuery extends Query
{
    /**
     * Compose the timekeeping dashboard summary from existing query classes.
     * No new SQL — every metric is delegated to the owning query.
     *
     * Accepted params:
     *   date       – target attendance date (default: today, MAX fallback when no logs)
     *   idperiod   – navigate to a specific pay period
     *   prev/next  – navigate prev/next pay period
     *   bust       – when truthy, bypass the 60-second cache
     */
    public static function execute($params = [])
    {
        // ── 1. Resolve the active pay period ───────────────────────────────
        $cutoff = HandlePayPeriodQuery::handlePeriod($params);

        // handlePeriod may return a JsonResponse on 404 — guard against it.
        if (!is_array($cutoff) || empty($cutoff['id'])) {
            $cutoff = null;
        }

        $periodId   = $cutoff['id'] ?? null;
        $targetDate = $params['date'] ?? date('Y-m-d');

        // ── 2. Always compute live metrics (no stale caching) ──────────────
        return self::compose($params, $cutoff, $periodId, $targetDate);
    }

    // ── Private composition method ─────────────────────────────────────────

    private static function compose($params, $cutoff, $periodId, $targetDate)
    {
        // ── Period envelope ────────────────────────────────────────────────
        $period = null;
        if ($cutoff) {
            $pStart = $cutoff['period_start'] ?? null;
            $pEnd   = $cutoff['period_end']   ?? null;
            $label  = '';
            if ($pStart && $pEnd) {
                $label = Carbon::parse($pStart)->format('M d') . ' – ' .
                         Carbon::parse($pEnd)->format('M d, Y');
            }
            $period = [
                'id'              => $cutoff['id'],
                'periodStart'     => $pStart,
                'periodEnd'       => $pEnd,
                'label'           => $label,
                'tkProcessStatus' => (int)($cutoff['tk_process_status'] ?? 0),
            ];
        }

        // ── asOf: detect fallback date ─────────────────────────────────────
        $asOfDate      = $targetDate;
        $isFallback    = false;
        $hasLogsToday  = \App\Models\Timesheet::where('date', $targetDate)->exists();
        if (!$hasLogsToday) {
            $maxDate = \App\Models\Timesheet::max('date');
            if ($maxDate) {
                $asOfDate   = is_string($maxDate) ? $maxDate : $maxDate->format('Y-m-d');
                $isFallback = ($asOfDate !== $targetDate);
            }
        }

        $asOf = [
            'date'        => $asOfDate,
            'isFallback'  => $isFallback,
            'generatedAt' => now()->format('Y-m-d H:i:s'),
        ];

        // ── 3. Closing / processing status ────────────────────────────────
        $lockResult = GetPeriodLockStatusQuery::execute($params);
        $totalEmployees = $lockResult['totalEmployees']  ?? 0;
        $processedCount = $lockResult['processedCount']  ?? 0;
        $lockedCount    = $lockResult['lockedCount']     ?? 0;
        $exceptionsCount= $lockResult['exceptionsCount'] ?? 0;
        $processedPct   = $totalEmployees > 0
            ? min(100, (int)round(($processedCount / $totalEmployees) * 100))
            : 0;

        $closing = [
            'status'          => $lockResult['status'] ?? 'Open',
            'totalEmployees'  => $totalEmployees,
            'processedCount'  => $processedCount,
            'lockedCount'     => $lockedCount,
            'exceptionsCount' => $exceptionsCount,
            'processedPct'    => $processedPct,
        ];

        // ── 4. Attendance KPI stats ────────────────────────────────────────
        $monitoringResult = GetDailyMonitoringDashboardQuery::execute(['date' => $asOfDate]);
        $stats = $monitoringResult['stats'] ?? [];

        $attendance = [
            'headcount'      => $stats['headcount']    ?? 0,
            'present'        => $stats['present']      ?? 0,
            'late'           => $stats['late']         ?? 0,
            'absent'         => $stats['absent']       ?? 0,
            'leave'          => $stats['leave']        ?? 0,
            'underReview'    => $stats['underReview']  ?? 0,
            'checkedInRate'  => $stats['checkedInRate'] ?? 0,
        ];

        // ── 5. Queue counts (all 5 categories) ────────────────────────────
        $stats5 = GetTimesheetAdjustmentStatisticsQuery::execute([]);

        $categoryTableMap = [
            'logsheet'     => 'app_adjustment',
            'change-shift' => 'app_shift',
            'overtime'     => 'app_overtime',
            'obt'          => 'app_obt',
            'leaves'       => 'app_leave',
        ];

        $byCat = [];
        foreach (array_keys($categoryTableMap) as $cat) {
            $catStat = GetTimesheetAdjustmentStatisticsQuery::execute(['category' => $cat]);
            $byCat[$cat] = $catStat['pending'] ?? 0;
        }

        $queueCounts = [
            'total'      => $stats5['total']    ?? 0,
            'pending'    => $stats5['pending']  ?? 0,
            'approved'   => $stats5['approved'] ?? 0,
            'rejected'   => $stats5['rejected'] ?? 0,
            'byCategory' => $byCat,
        ];

        // ── 6. Approval Queue — top 10 pending across 5 categories ────────
        $routeMap = [
            'logsheet'     => 'tk_applications_logsheet',
            'change-shift' => 'tk_applications_change_shift',
            'overtime'     => 'tk_applications_overtime',
            'obt'          => 'tk_applications_official_business_trip',
            'leaves'       => 'tk_applications_leaves',
        ];

        $categoryLabelMap = [
            'logsheet'     => 'Missed Punch In',
            'change-shift' => 'Change Shift',
            'overtime'     => 'Overtime',
            'obt'          => 'Official Business',
            'leaves'       => 'Leave Application',
        ];

        $allPending = [];
        foreach (array_keys($categoryTableMap) as $cat) {
            $catResult = GetTimesheetAdjustmentsQuery::execute([
                'category' => $cat,
                'status'   => 0,      // pending only
                'per_page' => 5,
                'page'     => 1,
            ]);

            $rows = $catResult['data'] ?? [];
            foreach ($rows as $row) {
                // Guard: only include genuinely pending records
                if (($row['status'] ?? null) != 0) continue;

                $allPending[] = [
                    'id'            => $row['id']           ?? null,
                    'category'      => $cat,
                    'categoryLabel' => $categoryLabelMap[$cat] ?? ucfirst($cat),
                    'docNumber'     => $row['docnumber']    ?? $row['doc_number']    ?? ('REQ-' . ($row['id'] ?? '')),
                    'empId'         => $row['empid']        ?? ($row['employee']['empid'] ?? ''),
                    'employeeName'  => $row['employee_name'] ?? ($row['employee']['fullname'] ?? ($row['fullname'] ?? '')),
                    'position'      => $row['position']     ?? ($row['employee']['position'] ?? ''),
                    'unit'          => $row['unit']         ?? ($row['employee']['unit'] ?? ''),
                    'profile'       => $row['profile']      ?? ($row['employee']['profile'] ?? null),
                    'date'          => $row['date']         ?? ($row['filed_date'] ?? ''),
                    'remarks'       => $row['remarks']      ?? ($row['description'] ?? ''),
                    'status'        => $row['status']       ?? 0,
                    'filedAt'       => $row['created_at']   ?? ($row['filed_at'] ?? ''),
                    'routeName'     => $routeMap[$cat],
                ];
            }
        }

        // Sort by filedAt descending, cap at 10
        usort($allPending, fn($a, $b) => strcmp($b['filedAt'], $a['filedAt']));
        $approvalQueue = array_slice($allPending, 0, 10);

        // ── 7. Clocked-in panel — present employees (cap 8) ───────────────
        $boardResult = GetDailyAttendanceBoardQuery::execute([
            'date'   => $asOfDate,
            'status' => 'Present',
        ]);

        $boardRows = $boardResult['data'] ?? [];
        $clockedIn = array_slice(
            array_map(fn($row) => [
                'empId'    => $row['empid']    ?? '',
                'fullname' => $row['fullname'] ?? '',
                'position' => $row['position'] ?? '',
                'unit'     => $row['unit']     ?? '',
                'profile'  => $row['profile']  ?? null,
                'shift'    => $row['shift']    ?? '',
                'timein'   => $row['timein']   ?? '--:--',
                'timeout'  => $row['timeout']  ?? '--:--',
                'status'   => $row['status']   ?? 'Present',
                'warning'  => $row['warning']  ?? null,
            ], $boardRows),
            0,
            8
        );

        // ── 8. Urgent alerts ──────────────────────────────────────────────
        $exceptionsRaw = GetExceptionsQuery::execute(['status' => 'Unresolved']);
        $resolutionStats = GetResolutionStatisticsQuery::execute();

        $exceptionsArr = is_object($exceptionsRaw) && method_exists($exceptionsRaw, 'toArray')
            ? $exceptionsRaw->toArray()
            : (array)$exceptionsRaw;

        $alertItems = [];
        foreach (array_slice($exceptionsArr, 0, 5) as $exc) {
            $alertItems[] = [
                'id'           => $exc['id']         ?? null,
                'empId'        => $exc['empid']      ?? '',
                'employeeName' => $exc['fullname']   ?? '',
                'profile'      => null,               // not returned by GetExceptionsQuery
                'issueType'    => $exc['issue_type'] ?? '',
                'severity'     => $exc['severity']   ?? 'Low',
                'createdAt'    => $exc['created_at'] ?? '',
            ];
        }

        $alerts = [
            'unresolvedExceptions' => $resolutionStats['unresolvedExceptions'] ?? 0,
            'pendingDisputes'      => $resolutionStats['pendingDisputes']       ?? 0,
            'slaRate'              => $resolutionStats['slaRate']               ?? 100.0,
            'items'                => $alertItems,
        ];

        // ── 9. Roster week strip ──────────────────────────────────────────
        $weekStart = Carbon::now()->startOfWeek(Carbon::MONDAY);
        $roster    = self::buildRosterStrip($weekStart);

        // ── 10. Upcoming holidays (next 30 days, cap 5) ───────────────────
        $today         = Carbon::today();
        $in30          = $today->copy()->addDays(30);
        $allHolidays   = GetHolidaysQuery::execute([]);

        $upcomingHolidays = [];
        foreach ($allHolidays as $h) {
            if (!isset($h['date'])) continue;
            $hDate = Carbon::parse($h['date']);
            if ($hDate->gte($today) && $hDate->lte($in30)) {
                $upcomingHolidays[] = [
                    'date'     => $h['date'],
                    'name'     => $h['name'],
                    'type'     => $h['type'] ?? 'Holiday',
                    'daysAway' => (int)$today->diffInDays($hDate),
                ];
            }
        }

        usort($upcomingHolidays, fn($a, $b) => strcmp($a['date'], $b['date']));
        $holidays = array_slice($upcomingHolidays, 0, 5);

        // ── 11. Recent activity (timekeeping modules, cap 8) ──────────────
        $logsResult = GetTransactionLogsQuery::execute([
            'entries' => 20,
            'sort'    => 'desc',
        ]);

        $rawLogs = [];
        if (isset($logsResult['translog'])) {
            $translog = $logsResult['translog'];
            if (is_object($translog) && method_exists($translog, 'items')) {
                $rawLogs = $translog->items();
            } elseif (is_array($translog)) {
                $rawLogs = $translog['data'] ?? $translog;
            }
        } elseif (isset($logsResult['data'])) {
            $rawLogs = $logsResult['data'];
        }

        $timekeepingModules = [
            'Timesheet Processing', 'Timesheet Adjustment', 'Timesheet Closing',
            'Leave Records', 'Biometric Sync', 'Resolution Center', 'Duty Roster',
            'Daily Monitoring', 'Holidays', 'Timekeeping', 'Timesheet', 'Attendance', 'Leave'
        ];

        $activity = [];
        foreach ($rawLogs as $logItem) {
            $log = is_object($logItem) ? (method_exists($logItem, 'toArray') ? $logItem->toArray() : (array)$logItem) : (array)$logItem;
            $module = $log['module'] ?? '';

            // Filter for timekeeping-related modules if module is populated
            if (!empty($module) && !empty($timekeepingModules)) {
                $isTimekeeping = false;
                foreach ($timekeepingModules as $tm) {
                    if (stripos($module, $tm) !== false) {
                        $isTimekeeping = true;
                        break;
                    }
                }
                // If not explicitly timekeeping module, skip unless we have fewer than 3 items
                if (!$isTimekeeping && count($activity) >= 3) {
                    continue;
                }
            }

            $createdAtStr = '';
            if (isset($log['created_at'])) {
                $createdAtStr = is_string($log['created_at']) 
                    ? $log['created_at'] 
                    : (method_exists($log['created_at'], 'format') ? $log['created_at']->format('Y-m-d H:i:s') : (string)$log['created_at']);
            }

            $activity[] = [
                'id'          => $log['id']          ?? null,
                'module'      => $log['module']      ?? 'Timekeeping',
                'action'      => $log['action_type_str'] ?? 'Log',
                'description' => $log['action']      ?? 'Timekeeping record updated',
                'user'        => $log['createdby']   ?? 'System',
                'createdAt'   => $createdAtStr,
            ];

            if (count($activity) >= 8) break;
        }

        // ── 12. Analytics rollup ──────────────────────────────────────────
        $analytics = self::buildAnalytics($attendance, $alerts, $roster, $monitoringResult, $weekStart);

        return [
            'period'        => $period,
            'asOf'          => $asOf,
            'closing'       => $closing,
            'attendance'    => $attendance,
            'queueCounts'   => $queueCounts,
            'approvalQueue' => $approvalQueue,
            'clockedIn'     => $clockedIn,
            'alerts'        => $alerts,
            'roster'        => $roster,
            'holidays'      => $holidays,
            'activity'      => $activity,
            'analytics'     => $analytics,
        ];
    }

    /**
     * Build rich timekeeping & workforce analytics payload.
     */
    private static function buildAnalytics(array $attendance, array $alerts, array $roster, array $monitoringResult, Carbon $weekStart): array
    {
        $headcount = $attendance['headcount'] ?? 1;
        $present = $attendance['present'] ?? 0;
        $late = $attendance['late'] ?? 0;
        $onTime = max(0, $present - $late);
        $punctualityRate = $present > 0 ? round(($onTime / $present) * 100, 1) : 0.0;
        $attendanceRate = $attendance['checkedInRate'] ?? ($headcount > 0 ? round(($present / $headcount) * 100, 1) : 0);

        // Date range for the 7-day strip
        $weekEnd = $weekStart->copy()->addDays(6);
        $weekStartStr = $weekStart->format('Y-m-d');
        $weekEndStr = $weekEnd->format('Y-m-d');

        // Query real timesheet records across the week
        $weekTimesheets = \App\Models\Timesheet::whereBetween('date', [$weekStartStr, $weekEndStr])
            ->get()
            ->groupBy('date');

        // Query approved leaves across the week
        $weekLeaves = \Illuminate\Support\Facades\DB::table('app_leave')
            ->whereBetween('date', [$weekStartStr, $weekEndStr])
            ->where('status', 1)
            ->get()
            ->groupBy('date');

        // Weekly velocity from actual roster & database logs
        $days = $roster['days'] ?? [];
        $weeklyVelocity = [];
        $totalSlots = 0;
        $activeDaysRates = [];

        foreach ($days as $day) {
            $dateStr = $day['date'] ?? '';
            $totalSlots += ($day['total'] ?? 0);
            $dayTotal = $day['total'] > 0 ? (int)$day['total'] : (int)$headcount;

            $dayLogs = $weekTimesheets->get($dateStr);
            $hasLogs = $dayLogs && $dayLogs->isNotEmpty();

            $dayPresent = 0;
            $dayLate = 0;
            $dayAbsent = 0;
            $dayLeave = isset($weekLeaves[$dateStr]) ? count($weekLeaves[$dateStr]) : 0;

            if ($hasLogs) {
                foreach ($dayLogs as $ts) {
                    $timein = $ts->timein ?? '';
                    if (!empty($timein) && $timein !== '--:--') {
                        $dayPresent++;
                        if ((float)($ts->late ?? 0) > 0) {
                            $dayLate++;
                        }
                    } elseif ((float)($ts->absent ?? 0) > 0) {
                        $dayAbsent++;
                    }
                }
                $effectiveRoster = max(1, $dayTotal - $dayLeave);
                $dayRate = min(100.0, round(($dayPresent / $effectiveRoster) * 100, 1));
                $activeDaysRates[] = $dayRate;
            } else {
                $dayRate = 0.0;
            }

            $weeklyVelocity[] = [
                'date'           => $dateStr,
                'dayLabel'       => $day['dayLabel'] ?? '',
                'attendanceRate' => $dayRate,
                'presentCount'   => $dayPresent,
                'rosterTotal'    => $dayTotal,
                'lateCount'      => $dayLate,
                'absentCount'    => $dayAbsent,
                'hasLogs'        => $hasLogs,
                'isHoliday'      => $day['isHoliday'] ?? false,
                'holidayName'    => $day['holidayName'] ?? null,
            ];
        }

        $realAvgRate = count($activeDaysRates) > 0
            ? round(array_sum($activeDaysRates) / count($activeDaysRates), 1)
            : (float)$attendanceRate;

        // Shift distribution aggregates
        $shiftMap = [];
        foreach ($days as $day) {
            foreach ($day['shifts'] ?? [] as $s) {
                $name = $s['name'] ?? 'Regular Day Shift';
                if (!isset($shiftMap[$name])) {
                    $shiftMap[$name] = ['count' => 0, 'color' => $s['color'] ?? 'blue'];
                }
                $shiftMap[$name]['count'] += ($s['count'] ?? 0);
            }
        }

        $totalShiftCount = array_sum(array_column($shiftMap, 'count')) ?: 1;
        $shiftDistribution = [];
        foreach ($shiftMap as $name => $sData) {
            $shiftDistribution[] = [
                'name'       => $name,
                'count'      => $sData['count'],
                'percentage' => (int)round(($sData['count'] / $totalShiftCount) * 100),
                'color'      => $sData['color'],
            ];
        }

        // Unit Health from daily monitoring breakdown
        $deptRaw = $monitoringResult['deptBreakdown'] ?? [];
        $unitHealth = [];
        foreach ($deptRaw as $dept) {
            $dTotal = (int)($dept['total'] ?? 0);
            $dPresent = (int)($dept['present'] ?? 0);
            $dRate = $dTotal > 0 ? round(($dPresent / $dTotal) * 100, 1) : 100.0;

            $unitHealth[] = [
                'name'      => $dept['name'] ?? 'General',
                'headcount' => $dTotal,
                'present'   => $dPresent,
                'rate'      => $dRate,
            ];
        }

        return [
            'kpis' => [
                'attendanceRate'    => $realAvgRate,
                'punctualityRate'   => $punctualityRate,
                'activeRosterSlots' => $totalSlots ?: $headcount * 5,
                'slaRate'           => (float)($alerts['slaRate'] ?? 98.5),
            ],
            'weeklyVelocity'    => $weeklyVelocity,
            'shiftDistribution' => $shiftDistribution,
            'unitHealth'        => $unitHealth,
        ];
    }

    /**
     * Build the 7-day week-strip roster.
     */
    private static function buildRosterStrip(Carbon $weekStart): array
    {
        $weekEnd = $weekStart->copy()->addDays(6);

        // Fetch raw per-employee assignments for the week
        $rosterResult = GetDutyRosterQuery::execute([
            'startDate' => $weekStart->format('Y-m-d'),
            'endDate'   => $weekEnd->format('Y-m-d'),
            'entries'   => -1,   // no pagination — full set
        ]);

        $employees  = $rosterResult['employees'] ?? [];
        $rosterData = $rosterResult['roster']    ?? [];

        // Index holiday flags by date string
        $holidaysByDate = [];
        $allHolidays = GetHolidaysQuery::execute([]);
        foreach ($allHolidays as $h) {
            if (!empty($h['date'])) {
                $holidaysByDate[$h['date']] = $h['name'] ?? 'Holiday';
            }
        }

        // Build day-indexed aggregation
        $dayMap = [];
        for ($i = 0; $i <= 6; $i++) {
            $d = $weekStart->copy()->addDays($i)->format('Y-m-d');
            $dayMap[$d] = ['total' => 0, 'shifts' => []];
        }

        // Walk per-employee assignment entries
        foreach ($employees as $emp) {
            $empid = $emp['empid'] ?? ($emp['id'] ?? null);
            if (!$empid || !isset($rosterData[$empid])) continue;

            $empSchedule = $rosterData[$empid];
            foreach ($empSchedule as $date => $shiftDetails) {
                if (!$date || !isset($dayMap[$date]) || empty($shiftDetails)) continue;

                $shiftName = $shiftDetails['shiftName'] ?? 'Scheduled';
                
                // Color coding based on shift type
                $color = 'blue';
                if ($shiftName === 'On Leave') {
                    $color = 'amber';
                } elseif (stripos($shiftName, 'Rest') !== false || ($shiftDetails['shiftCode'] ?? '') === 'REST') {
                    $color = 'emerald';
                } elseif (stripos($shiftName, 'Night') !== false) {
                    $color = 'indigo';
                }

                $dayMap[$date]['total']++;
                if (!isset($dayMap[$date]['shifts'][$shiftName])) {
                    $dayMap[$date]['shifts'][$shiftName] = ['count' => 0, 'color' => $color];
                }
                $dayMap[$date]['shifts'][$shiftName]['count']++;
            }
        }

        $days = [];
        foreach ($dayMap as $date => $agg) {
            $carbonDate = Carbon::parse($date);
            $isHoliday  = isset($holidaysByDate[$date]);

            $shifts = [];
            foreach ($agg['shifts'] as $name => $data) {
                $shifts[] = [
                    'name'  => $name,
                    'color' => $data['color'],
                    'count' => $data['count'],
                ];
            }

            // Sort shifts by count desc
            usort($shifts, fn($a, $b) => $b['count'] - $a['count']);

            $days[] = [
                'date'        => $date,
                'dayLabel'    => $carbonDate->format('D'),
                'total'       => $agg['total'],
                'shifts'      => $shifts,
                'isHoliday'   => $isHoliday,
                'holidayName' => $isHoliday ? $holidaysByDate[$date] : null,
            ];
        }

        return [
            'weekStart' => $weekStart->format('Y-m-d'),
            'days'      => $days,
        ];
    }
}
