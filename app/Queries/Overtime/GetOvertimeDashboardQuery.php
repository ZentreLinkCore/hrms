<?php

namespace App\Queries\Overtime;

use App\Queries\Query;
use App\Models\AppOvertime;
use App\Models\Shift;
use App\Queries\AttendanceAdjustment\HandleAttendanceAdjustmentQuery;
use App\Handlers\Timesheet\HandleTimesheetLogs;
use DateTime;
use Carbon\Carbon;

class GetOvertimeDashboardQuery extends Query
{
    public static function forAccount($idacct): array
    {
        $overtimeApps = AppOvertime::where('idacct', $idacct)->get();

        // Calculate summary stats
        $totalHours = 0;
        $approvedHours = 0;
        $pendingHours = 0;

        foreach ($overtimeApps as $app) {
            $totalHours += $app->planhrs ?? 0;
            if ($app->status == 1) {
                $approvedHours += $app->planhrs ?? 0;
            }
            if ($app->status == 0) {
                $pendingHours += $app->planhrs ?? 0;
            }
        }

        // Monthly stats
        $currentMonth = now()->format('Y-m');
        $thisMonthApps = AppOvertime::where('idacct', $idacct)
            ->whereRaw("DATE_FORMAT(date_from, '%Y-%m') = ?", [$currentMonth])
            ->count();

        $approvedApps = AppOvertime::where('idacct', $idacct)
            ->where('status', 1)
            ->count();

        // Check available OT for today
        $today = now()->format('Y-m-d');
        $todayTimelogs = HandleTimesheetLogs::checkTimeLogs($today, $idacct, 'ot');

        // Check if OT already filed for today
        $alreadyFiledToday = AppOvertime::where('idacct', $idacct)
            ->where('date_from', $today)
            ->whereIn('status', [0, 1]) // Pending or Approved
            ->exists();

        // If no timelogs, check for approved attendance adjustment
        if (empty($todayTimelogs) || !isset($todayTimelogs['timelogs']) || empty($todayTimelogs['timelogs'])) {
            $aaLogs = HandleAttendanceAdjustmentQuery::checkAdjustmentLogs($today, $idacct);
            if ($aaLogs) {
                $todayTimelogs = ['timelogs' => $aaLogs];
            }
        }

        $availableOT = null;
        if ($todayTimelogs && isset($todayTimelogs['timelogs'])) {
            // Get the Timesheet/AppAdjustment object
            $logs = $todayTimelogs['timelogs'];

            // Convert object to array if needed for easier access
            if (is_object($logs)) {
                $logs = $logs->toArray();
            }

            if ($logs && (isset($logs['timein']) || isset($logs['stime']))) {
                // Handle both Timesheet and AppAdjustment structures
                $regularHours = floatval($logs['reghrs'] ?? $logs['hrs'] ?? 8);
                $shiftEnd = $logs['ftime'] ?? null; // Shift end time

                // For AppAdjustment: stime = timein, etime = timeout
                $timein = $logs['timein'] ?? $logs['stime'] ?? null;
                $timeout = $logs['timeout'] ?? $logs['etime'] ?? null;

                // If no shift end time but we have idshift, get it from Shift table
                if (!$shiftEnd && isset($logs['idshift']) && $logs['idshift']) {
                    $shift = Shift::find($logs['idshift']);
                    if ($shift) {
                        $shiftEnd = $shift->ftime;
                        if (!$regularHours || $regularHours == 8) {
                            $regularHours = floatval($shift->reghrs ?? 8);
                        }
                    }
                }

                // Determine end time: use timeout if available, otherwise use current time if past shift end
                $endTime = null;
                $isEstimated = false;

                if ($timeout) {
                    // User has clocked out
                    $endTime = new DateTime($today . ' ' . $timeout);
                } elseif ($shiftEnd) {
                    // User still working - check if current time is past shift end
                    $now = now();
                    $shiftEndTime = new DateTime($today . ' ' . $shiftEnd);

                    if ($now > $shiftEndTime) {
                        // Past shift end - use current time for estimation
                        $endTime = $now;
                        $isEstimated = true;
                    }
                }

                // Calculate available OT if we have an end time
                if ($endTime) {
                    $startTime = new DateTime($today . ' ' . $timein);

                    // Calculate total worked hours
                    $interval = $startTime->diff($endTime);
                    $totalWorkedHours = ($interval->days * 24) + $interval->h + ($interval->i / 60) + ($interval->s / 3600);

                    $availableExtraHours = max(0, $totalWorkedHours - $regularHours);

                    // Only show if there's at least 1 hour of OT available
                    if ($availableExtraHours >= 1) {
                        $availableOT = [
                            'total_worked' => round($totalWorkedHours, 2),
                            'regular_hours' => $regularHours,
                            'available_hours' => round($availableExtraHours, 2),
                            'date' => $today,
                            'is_estimated' => $isEstimated, // true if user hasn't clocked out yet
                        ];
                    }
                }
            }
        }

        // Recent applications (limit 10)
        $recentApps = AppOvertime::where('idacct', $idacct)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($app) {
                return [
                    'id' => $app->id,
                    'date' => $app->date_from,
                    'date_formatted' => Carbon::parse($app->date_from)->format('M d, Y'),
                    'hours' => $app->planhrs ?? 0,
                    'start_time' => $app->stime ? Carbon::parse($app->stime)->format('g:i A') : null,
                    'end_time' => $app->etime ? Carbon::parse($app->etime)->format('g:i A') : null,
                    'time_range' => ($app->stime && $app->etime)
                        ? Carbon::parse($app->stime)->format('g:i A') . ' - ' . Carbon::parse($app->etime)->format('g:i A')
                        : null,
                    'reason' => $app->remarks,
                    'status' => match ($app->status) {
                        1 => 'approved',
                        2 => 'rejected',
                        default => 'pending',
                    },
                ];
            });

        return [
            'summary' => [
                'total_hours' => round($totalHours, 2),
                'approved_hours' => round($approvedHours, 2),
                'pending_hours' => round($pendingHours, 2),
            ],
            'stats' => [
                'this_month' => $thisMonthApps,
                'approved' => $approvedApps,
            ],
            'available_ot_today' => $availableOT,
            'already_filed_today' => $alreadyFiledToday,
            'recent_applications' => $recentApps,
        ];
    }
}
