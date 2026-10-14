<?php

namespace App\Actions\Notifications;

use App\Actions\Action;
use App\Actions\Shift\ResolveShiftForDateAction;
use App\Models\Account;
use App\Models\AppLeave;
use App\Models\AppOfficialBusinessTrip;
use App\Models\Holiday;
use App\Models\Notification;
use App\Models\NotificationSetting;
use App\Models\Shift;
use App\Models\Timelog;
use App\Models\Timesheet;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CheckMissingAttendanceAction extends Action
{
    /**
     * Check active employees for missing time-in or time-out on a given date.
     *
     * @param string|null $date Target date in Y-m-d format (defaults to today)
     * @param int|null $targetIdacct Specific account id or null for all active employees
     * @param Carbon|null $currentTime Simulated or real current time for schedule comparisons
     * @return array Summary of processed, alerted, and skipped counts
     */
    public static function execute(?string $date = null, ?int $targetIdacct = null, ?Carbon $currentTime = null): array
    {
        $date = $date ?: Carbon::today()->format('Y-m-d');
        $now = $currentTime ?: Carbon::now();

        $stats = [
            'evaluated' => 0,
            'time_in_alerts' => 0,
            'time_out_alerts' => 0,
            'skipped' => 0,
            'auto_resolved' => 0,
        ];

        // 1. Holiday Check — If the target date is a holiday, company-wide attendance reminders are suppressed
        $isHoliday = Holiday::whereDate('date', $date)->exists();
        if ($isHoliday) {
            return array_merge($stats, ['reason' => 'Holiday on date']);
        }

        // 2. Query target employee(s)
        $query = Account::where('status', 1);
        if ($targetIdacct) {
            $query->where('id', $targetIdacct);
        }
        $employees = $query->get(['id', 'empid', 'fname', 'lname', 'status']);

        foreach ($employees as $employee) {
            $idacct = (int) $employee->id;
            $stats['evaluated']++;

            // 3. User Notification Settings Check
            if (\Illuminate\Support\Facades\Schema::hasTable('notification_settings')) {
                $setting = NotificationSetting::where('idacct', $idacct)->first();
                if ($setting && isset($setting->reminder_missing_attendance) && !$setting->reminder_missing_attendance) {
                    $stats['skipped']++;
                    continue;
                }
            }

            // 4. Resolve effective shift for this date
            $shiftId = ResolveShiftForDateAction::execute($idacct, $date);
            if (!$shiftId || $shiftId === 1) {
                // Rest day
                $stats['skipped']++;
                continue;
            }

            $shift = Shift::find($shiftId);
            if (!$shift || strtoupper($shift->code ?? '') === 'REST' || str_contains(strtolower($shift->type ?? ''), 'rest')) {
                // Explicit rest day
                $stats['skipped']++;
                continue;
            }

            // 5. Check Approved Leave for this date
            $hasLeave = AppLeave::where('idacct', $idacct)
                ->where('date', $date)
                ->where('status', 1)
                ->exists();
            if ($hasLeave) {
                $stats['skipped']++;
                continue;
            }

            // 6. Check Approved Official Business Trip for this date
            $hasObt = AppOfficialBusinessTrip::where('idacct', $idacct)
                ->where('date', $date)
                ->where('status', 1)
                ->exists();
            if ($hasObt) {
                $stats['skipped']++;
                continue;
            }

            // Parse shift start and end times
            $shiftStartStr = $shift->stime ? substr($shift->stime, 0, 5) : '08:00';
            $shiftEndStr = $shift->ftime ? substr($shift->ftime, 0, 5) : '17:00';

            $shiftStart = Carbon::parse("{$date} {$shiftStartStr}");
            $shiftEnd = Carbon::parse("{$date} {$shiftEndStr}");
            if ($shiftEnd->lessThan($shiftStart)) {
                // Overnight shift ending the following morning
                $shiftEnd->addDay();
            }

            $graceMinutes = 30; // 30-minute grace period past shift boundary
            $timeInGraceDeadline = $shiftStart->copy()->addMinutes($graceMinutes);
            $timeOutGraceDeadline = $shiftEnd->copy()->addMinutes($graceMinutes);

            // 7. Check Actual Attendance Logs
            $hasTimeIn = self::hasTimeIn($idacct, $date);
            $hasTimeOut = self::hasTimeOut($idacct, $date);

            // Check if user has active missing-attendance alerts that can be auto-resolved
            if (\Illuminate\Support\Facades\Schema::hasTable('notifications')) {
                if ($hasTimeIn) {
                    $timeInDedup = "missing_time_in_{$idacct}_{$date}";
                    $resolved = Notification::where('dedup_key', $timeInDedup)
                        ->where('status', 1)
                        ->where('action_state', 'pending')
                        ->update([
                            'action_state' => 'resolved',
                            'read_at' => Carbon::now(),
                        ]);
                    if ($resolved > 0) {
                        $stats['auto_resolved'] += $resolved;
                    }
                }

                if ($hasTimeOut) {
                    $timeOutDedup = "missing_time_out_{$idacct}_{$date}";
                    $resolved = Notification::where('dedup_key', $timeOutDedup)
                        ->where('status', 1)
                        ->where('action_state', 'pending')
                        ->update([
                            'action_state' => 'resolved',
                            'read_at' => Carbon::now(),
                        ]);
                    if ($resolved > 0) {
                        $stats['auto_resolved'] += $resolved;
                    }
                }
            }

            // 8. Evaluate Missing Time-In
            if (!$hasTimeIn) {
                if ($now->greaterThanOrEqualTo($timeInGraceDeadline)) {
                    $dedupKey = "missing_time_in_{$idacct}_{$date}";
                    $notification = CreateNotificationAction::execute(
                        $idacct,
                        'timekeeping.missing_time_in',
                        'attendance',
                        'Missing Time-In Alert',
                        "You have not logged in for your scheduled {$shiftStartStr} shift on {$date}. Please log your attendance or file an adjustment.",
                        [
                            'dedup_key' => $dedupKey,
                            'priority' => 'normal',
                            'resource_type' => 'timesheet',
                            'is_actionable' => true,
                            'action_state' => 'pending',
                            'data' => [
                                'date' => $date,
                                'shift_id' => $shift->id,
                                'shift_time' => $shiftStartStr,
                            ],
                        ]
                    );

                    if ($notification) {
                        $stats['time_in_alerts']++;
                    }
                }
            } else {
                // 9. Evaluate Missing Time-Out (only if employee timed in)
                if (!$hasTimeOut && $now->greaterThanOrEqualTo($timeOutGraceDeadline)) {
                    $dedupKey = "missing_time_out_{$idacct}_{$date}";
                    $notification = CreateNotificationAction::execute(
                        $idacct,
                        'timekeeping.missing_time_out',
                        'attendance',
                        'Missing Time-Out Alert',
                        "You have not logged out for your shift on {$date} ending at {$shiftEndStr}. Please log out or file an adjustment.",
                        [
                            'dedup_key' => $dedupKey,
                            'priority' => 'normal',
                            'resource_type' => 'timesheet',
                            'is_actionable' => true,
                            'action_state' => 'pending',
                            'data' => [
                                'date' => $date,
                                'shift_id' => $shift->id,
                                'shift_end' => $shiftEndStr,
                            ],
                        ]
                    );

                    if ($notification) {
                        $stats['time_out_alerts']++;
                    }
                }
            }
        }

        return $stats;
    }

    /**
     * Check if account has logged a time-in via timelogs or timesheet.
     */
    protected static function hasTimeIn(int $idacct, string $date): bool
    {
        // 1. Timelogs table
        $hasTimelog = Timelog::where('idacct', $idacct)
            ->whereDate('work_date', $date)
            ->where(function ($q) {
                $q->where('time_type', 'time_in')
                    ->orWhere('time_type', 'like', '%in%');
            })
            ->exists();

        if ($hasTimelog) {
            return true;
        }

        // 2. Timesheet table
        $hasTimesheet = Timesheet::where('idacct', $idacct)
            ->where('date', $date)
            ->whereNotNull('timein')
            ->where('timein', '!=', '')
            ->exists();

        return $hasTimesheet;
    }

    /**
     * Check if account has logged a time-out via timelogs or timesheet.
     */
    protected static function hasTimeOut(int $idacct, string $date): bool
    {
        // 1. Timelogs table
        $hasTimelog = Timelog::where('idacct', $idacct)
            ->whereDate('work_date', $date)
            ->where(function ($q) {
                $q->where('time_type', 'time_out')
                    ->orWhere('time_type', 'like', '%out%');
            })
            ->exists();

        if ($hasTimelog) {
            return true;
        }

        // 2. Timesheet table
        $hasTimesheet = Timesheet::where('idacct', $idacct)
            ->where('date', $date)
            ->whereNotNull('timeout')
            ->where('timeout', '!=', '')
            ->exists();

        return $hasTimesheet;
    }
}
