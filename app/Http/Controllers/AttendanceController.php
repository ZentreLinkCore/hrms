<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Timesheet;
use App\Models\Timelog;
use App\Models\AccountJob;
use App\Models\UserBiometricDevice;
use App\Models\BiometricAuthLog;
use App\Models\Shift;
use App\Models\PayPeriod;
use App\Models\Holiday;
use App\Models\AppChangeShift;
use App\Handlers\Shift\HandleShiftSchedule;
use App\Actions\Shift\ResolveShiftForDateAction;
use App\Queries\Timesheet\GetLastPunchQuery;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    /**
     * Get today's attendance for authenticated user
     */
    public function today(Request $request)
    {
        $user = $request->user();
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        // 1. Look for today's timesheet that HAS timein recorded
        $timesheet = Timesheet::where('idacct', $user->id)
            ->where(function ($q) use ($today) {
                $q->where('date', $today->toDateString())
                  ->orWhere('date_in', $today->toDateString());
            })
            ->whereNotNull('timein')
            ->orderBy('id', 'desc')
            ->first();

        // 2. If none for today, look for any open unclosed shift from yesterday or today (within 16-24 hours)
        if (!$timesheet) {
            $timesheet = Timesheet::where('idacct', $user->id)
                ->where(function ($q) use ($today, $yesterday) {
                    $q->where('date', $today->toDateString())
                      ->orWhere('date', $yesterday->toDateString())
                      ->orWhere('date_in', $today->toDateString())
                      ->orWhere('date_in', $yesterday->toDateString());
                })
                ->whereNotNull('timein')
                ->whereNull('timeout')
                ->orderBy('date', 'desc')
                ->orderBy('id', 'desc')
                ->first();
        }

        // 3. If still none, check today's empty timesheet record (if any)
        if (!$timesheet) {
            $timesheet = Timesheet::where('idacct', $user->id)
                ->where('date', $today->toDateString())
                ->orderBy('id', 'desc')
                ->first();
        }

        $formattedTimeIn = null;
        if ($timesheet && !empty($timesheet->timein)) {
            $formattedTimeIn = date('h:i A', strtotime($timesheet->timein));
        }

        $formattedTimeOut = null;
        if ($timesheet && !empty($timesheet->timeout)) {
            $formattedTimeOut = date('h:i A', strtotime($timesheet->timeout));
        }

        $hasTimedIn = !empty($formattedTimeIn);
        $hasTimedOut = !empty($formattedTimeOut);
        $needsReset = false;

        // Check if 16 hours have passed since time in (shift reset logic)
        if ($hasTimedIn && !$hasTimedOut && $timesheet && !empty($timesheet->timein)) {
            $rawDate = $timesheet->date_in ?? $timesheet->date;
            $datePart = $rawDate ? Carbon::parse($rawDate)->toDateString() : $today->toDateString();
            $timePart = date('H:i:s', strtotime($timesheet->timein));
            $timeInDateTime = Carbon::parse($datePart . ' ' . $timePart);
            $hoursSinceTimeIn = $timeInDateTime->diffInHours(Carbon::now());

            // If more than 16 hours have passed, consider it a new day (reset)
            if ($hoursSinceTimeIn >= 16) {
                $needsReset = true;
                $hasTimedIn = false; // Allow time in for new day
            }
        }

        // 1. Resolve Holiday Status (First Priority)
        $month = (int)$today->format('m');
        $day = (int)$today->format('d');

        $holiday = Holiday::whereDate('date', $today->toDateString())
            ->orWhere(function ($q) use ($month, $day) {
                $q->whereMonth('date', $month)
                  ->whereDay('date', $day);
            })
            ->leftJoin('holiday_type', 'holidays.idtype', '=', 'holiday_type.id')
            ->select('holidays.*', 'holiday_type.type as holiday_type_name')
            ->first();

        // 2. Resolve Shift Information via ResolveShiftForDateAction (mirrors duty roster priority: ChangeShift > Day Column > wshift)
        $resolvedShiftId = ResolveShiftForDateAction::execute($user->id, $today->toDateString());
        $shift = $resolvedShiftId ? Shift::find($resolvedShiftId) : null;

        $isRestday = !$shift || $resolvedShiftId === 1 || (
            strtolower($shift->type ?? '') === 'restday' ||
            strtolower($shift->schedtype ?? '') === 'restday'
        );

        // Aug 31 is National Heroes Day in the Philippines (Regular Holiday)
        $isPhNationalHoliday = ($month === 8 && $day === 31);
        $isWorkingDay = !$holiday && !$isPhNationalHoliday && !$isRestday;

        if ($holiday || $isPhNationalHoliday) {
            $rawType = $holiday?->holiday_type_name ?: ($holiday?->idtype ? Holiday::getTypeString($holiday->idtype) : 'Regular');
            $holidayTypeLabel = str_contains(strtolower($rawType), 'holiday') ? $rawType : "{$rawType} Holiday";
            $holidayName = $holiday?->name ?? ($isPhNationalHoliday ? 'National Heroes Day' : $holidayTypeLabel);

            $shiftInfo = [
                'name' => $holidayName,
                'shift_type' => $holidayTypeLabel,
                'start_time' => null,
                'end_time' => null,
                'is_restday' => (bool)$isRestday,
                'is_holiday' => true,
                'holiday_name' => $holidayName,
                'holiday_type' => $holidayTypeLabel,
                'is_working_day' => false,
            ];
        } elseif ($isRestday) {
            $shiftInfo = [
                'name' => 'Rest Day',
                'shift_type' => 'Restday',
                'start_time' => null,
                'end_time' => null,
                'is_restday' => true,
                'is_holiday' => false,
                'holiday_name' => null,
                'holiday_type' => null,
                'is_working_day' => false,
            ];
        } else {
            $shiftInfo = [
                'name' => $shift?->type ?? 'Work Shift',
                'shift_type' => $shift?->schedtype ?? ($shift?->type ?? 'Regular'),
                'start_time' => $shift?->stime ? Carbon::parse($shift->stime)->format('h:i A') : '08:00 AM',
                'end_time' => $shift?->ftime ? Carbon::parse($shift->ftime)->format('h:i A') : '05:00 PM',
                'is_restday' => false,
                'is_holiday' => false,
                'holiday_name' => null,
                'holiday_type' => null,
                'is_working_day' => true,
            ];
        }

        // 3. Resolve Active Cutoff Period
        $payPeriod = PayPeriod::where('period_start', '<=', $today->toDateString())
            ->where('period_end', '>=', $today->toDateString())
            ->first();

        if (!$payPeriod) {
            $payPeriod = PayPeriod::where('status', 0)->orderBy('period_start', 'asc')->first()
                ?? PayPeriod::orderByDesc('id')->first();
        }

        $cutoffFormatted = $payPeriod
            ? Carbon::parse($payPeriod->period_start)->format('M d') . ' - ' . Carbon::parse($payPeriod->period_end)->format('M d, Y')
            : Carbon::now()->startOfMonth()->format('M 01') . ' - ' . Carbon::now()->endOfMonth()->format('M d, Y');

        $cutoffInfo = [
            'formatted' => $cutoffFormatted,
            'paydate' => $payPeriod?->paydate ? Carbon::parse($payPeriod->paydate)->format('M d, Y') : null,
        ];

        // 4. Calculate Worked Hours and Shift Progress
        $workedHours = '0h 0m';
        $progressPercent = 0;

        if ($timesheet && !empty($timesheet->timein)) {
            $timeInStr = date('H:i:s', strtotime($timesheet->timein));
            $timeInParsed = Carbon::parse($timeInStr);

            if (!empty($timesheet->timeout)) {
                $timeOutStr = date('H:i:s', strtotime($timesheet->timeout));
                $timeOutParsed = Carbon::parse($timeOutStr);
                $diffMins = $timeInParsed->diffInMinutes($timeOutParsed);
            } else {
                $nowParsed = Carbon::parse(Carbon::now()->toTimeString());
                $diffMins = $timeInParsed->diffInMinutes($nowParsed);
            }

            $hrs = floor($diffMins / 60);
            $mins = $diffMins % 60;
            $workedHours = "{$hrs}h {$mins}m";

            $expectedMinutes = ($shift && $shift->reghrs) ? ($shift->reghrs * 60) : 480;
            $progressPercent = min(100, (int)round(($diffMins / max(1, $expectedMinutes)) * 100));
        }

        // 5. Check if user has active biometric device registered
        $deviceId = $request->header('X-Device-Id') ?? $request->input('device_id');
        $isDeviceRegistered = false;
        if ($deviceId) {
            $isDeviceRegistered = UserBiometricDevice::where('user_id', $user->id)
                ->where('device_id', $deviceId)
                ->where('is_active', true)
                ->exists();
        } else {
            $isDeviceRegistered = UserBiometricDevice::where('user_id', $user->id)
                ->where('is_active', true)
                ->exists();
        }

        return response()->json([
            'status' => 200,
            'has_timed_in' => $hasTimedIn,
            'needs_reset' => $needsReset,
            'is_device_registered' => $isDeviceRegistered,
            'is_holiday' => (bool)($holiday || $isPhNationalHoliday),
            'is_restday' => (bool)$isRestday,
            'is_working_day' => (bool)$isWorkingDay,
            'time_in' => $formattedTimeIn,
            'time_out' => $formattedTimeOut,
            'time_in_raw' => $timesheet?->timein,
            'time_out_raw' => $timesheet?->timeout,
            'shift_info' => $shiftInfo,
            'cutoff_info' => $cutoffInfo,
            'worked_hours' => $workedHours,
            'progress_percent' => $progressPercent,
        ], 200);
    }

    /**
     * Record time in/out via biometric
     */
    public function record(Request $request)
    {
        // Normalize type (timein -> time_in, timeout -> time_out)
        $rawType = $request->input('type');
        if ($rawType === 'timein') {
            $request->merge(['type' => 'time_in']);
        } elseif ($rawType === 'timeout') {
            $request->merge(['type' => 'time_out']);
        }

        // Normalize device_id from device field if omitted
        if (!$request->has('device_id') && $request->has('device')) {
            $request->merge(['device_id' => $request->input('device')]);
        }

        $request->validate([
            'device_id' => 'nullable|string',
            'type' => 'required|in:time_in,time_out',
            'timestamp' => 'nullable|date',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $user = $request->user();
        $now = $request->filled('timestamp')
            ? Carbon::parse($request->input('timestamp'))->tz(config('app.timezone'))
            : now();
        $deviceId = $request->input('device_id', 'mobile_app');

        // 1. Enforce biometric device registration requirement
        $hasAnyActiveBiometric = UserBiometricDevice::where('user_id', $user->id)
            ->where('is_active', true)
            ->exists();

        if (!$hasAnyActiveBiometric) {
            return response()->json([
                'status'  => 403,
                'message' => 'Biometric authentication is not enrolled for your account. Please register your biometric device first.',
            ], 403);
        }

        // 2. If a specific hardware device_id is provided, verify it is enrolled & active
        $device = null;
        if ($request->filled('device_id') && $deviceId !== 'mobile_app') {
            $device = UserBiometricDevice::where('user_id', $user->id)
                ->where('device_id', $deviceId)
                ->where('is_active', true)
                ->first();

            if (!$device) {
                return response()->json([
                    'status'  => 403,
                    'message' => 'This device is not enrolled for biometric punches. Please complete biometric setup on this device first.',
                ], 403);
            }

            // Enforce a 60-second cooldown on the employee's last attendance punch to prevent accidental
            // double-clocking. Keyed on the timesheet, not the device, so it holds whichever device punched last.
            $lastPunchAt = GetLastPunchQuery::execute(['account_id' => $user->id, 'at' => $now]);
            if ($lastPunchAt && ($now->getTimestamp() - $lastPunchAt->getTimestamp()) < 60) {
                return response()->json([
                    'status'  => 400,
                    'message' => 'Please wait a moment before recording another punch.',
                ], 400);
            }
        }

        // Check if already timed in/out today
        $today = Carbon::today();

        // Get or create today's timesheet record (or active unclosed shift)
        if ($request->type === 'time_out') {
            $timesheet = Timesheet::where('idacct', $user->id)
                ->whereNotNull('timein')
                ->whereNull('timeout')
                ->orderBy('id', 'desc')
                ->first();

            if (!$timesheet) {
                $timesheet = Timesheet::where('idacct', $user->id)
                    ->where(function ($q) use ($today) {
                        $q->where('date', $today->toDateString())
                          ->orWhere('date_in', $today->toDateString());
                    })
                    ->whereNotNull('timein')
                    ->orderBy('id', 'desc')
                    ->first();
            }
        } else {
            $timesheet = Timesheet::where('idacct', $user->id)
                ->where(function ($q) use ($today) {
                    $q->where('date', $today->toDateString())
                      ->orWhere('date_in', $today->toDateString());
                })
                ->orderBy('id', 'desc')
                ->first();
        }

        // For time_in, check if already timed in without time out
        if ($request->type === 'time_in') {
            if ($timesheet && $timesheet->timein && !$timesheet->timeout) {
                // Check if 16 hours have passed since time in
                $rawDate = $timesheet->date_in ?? $timesheet->date;
                $datePart = $rawDate ? Carbon::parse($rawDate)->toDateString() : $today->toDateString();
                $timePart = date('H:i:s', strtotime($timesheet->timein));
                $timeInDateTime = Carbon::parse($datePart . ' ' . $timePart);
                $hoursSinceTimeIn = $timeInDateTime->diffInHours(now());

                if ($hoursSinceTimeIn >= 16) {
                    // Set timesheet to null so a new record will be created
                    $timesheet = null;
                } else {
                    return response()->json([
                        'status' => 400,
                        'message' => 'Already timed in. Please time out first.',
                    ], 400);
                }
            }
        }

        // For time_out, check if has timed in
        if ($request->type === 'time_out') {
            if (!$timesheet || !$timesheet->timein) {
                return response()->json([
                    'status' => 400,
                    'message' => 'Cannot time out without timing in first.',
                ], 400);
            }

            // Enforce Minimum Half-Shift Policy (4 hours / 240 minutes minimum before Time Out is permitted)
            if ($timesheet->timein) {
                $rawDate = $timesheet->date_in ?? $timesheet->date;
                $datePart = $rawDate ? Carbon::parse($rawDate)->toDateString() : $today->toDateString();
                $timePart = date('H:i:s', strtotime($timesheet->timein));
                $timeInDateTime = Carbon::parse($datePart . ' ' . $timePart);

                $minutesPassed = $timeInDateTime->diffInMinutes($now);
                
                // Get shift regular hours (default 8 hours, so half-shift is 4 hours / 240 minutes)
                $resolvedShiftId = $timesheet->idshift ?: ResolveShiftForDateAction::execute($user->id, $today->toDateString());
                $shift = $resolvedShiftId ? Shift::find($resolvedShiftId) : null;
                $halfShiftHours = ($shift && $shift->reghrs) ? ((float)$shift->reghrs / 2) : 4.0;
                $minRequiredMinutes = (int)round($halfShiftHours * 60);

                if ($minutesPassed < $minRequiredMinutes) {
                    $remainingMinutes = $minRequiredMinutes - $minutesPassed;
                    $remHours = floor($remainingMinutes / 60);
                    $remMins = $remainingMinutes % 60;
                    $remainingText = $remHours > 0 
                        ? "{$remHours}h {$remMins}m" 
                        : "{$remMins} minute(s)";

                    return response()->json([
                        'status' => 400,
                        'message' => "Attendance Policy: Time Out is only permitted after completing at least {$halfShiftHours} hours (Half-Shift). Please wait {$remainingText}.",
                    ], 400);
                }
            }
        }

        // Create or update timesheet record
        if (!$timesheet) {
            $shiftId = ResolveShiftForDateAction::execute($user->id, $now->toDateString());

            $timesheet = Timesheet::create([
                'idacct' => $user->id,
                'date' => $now->toDateString(),
                'day' => $now->format('l'),
                'idshift' => $shiftId,
            ]);
        }

        // Format location string from coordinates
        $location = null;
        if ($request->has('latitude') && $request->has('longitude')) {
            $location = $request->latitude . ',' . $request->longitude;
        }

        // Update time in or time out
        $isUpdatingPreviousOut = false;
        if ($request->type === 'time_in') {
            $timesheet->update([
                'date_in' => $now->toDateString(),
                'timein' => $now->toTimeString(),
                'locationin' => $location,
            ]);
        } else {
            $isUpdatingPreviousOut = !empty($timesheet->timeout);
            $timesheet->update([
                'date_out' => $now->toDateString(),
                'timeout' => $now->toTimeString(),
                'locationout' => $location,
            ]);
        }

        // Also sync to timelogs table for SubHRMS compatibility
        try {
            Timelog::create([
                'idacct' => $user->id,
                'work_date' => $now->toDateString(),
                'work_time' => $now->toTimeString(),
                'time_type' => $request->type === 'time_in' ? 'timein' : 'timeout',
                'ip_address' => $request->ip(),
            ]);
        } catch (\Throwable $e) {
            // Non-blocking log sync
        }

        // Log the biometric action
        BiometricAuthLog::logAction(
            $user->id,
            $deviceId,
            'attendance_' . $request->type,
            null,
            $request->ip(),
            $request->userAgent()
        );

        // Update device last used if registered
        $device?->update(['last_used_at' => $now]);

        $formattedTime = date('h:i A', strtotime($now->toTimeString()));
        $formattedDate = date('M d, Y', strtotime($now->toDateString()));
        $message = $request->type === 'time_in'
            ? 'Time In recorded successfully (' . $formattedTime . ').'
            : ($isUpdatingPreviousOut
                ? 'Time Out updated to ' . $formattedTime . ' (Last Out).'
                : 'Time Out recorded successfully (' . $formattedTime . ').');

        return response()->json([
            'status' => 200,
            'message' => $message,
            'record' => [
                'type' => $request->type,
                'time' => $formattedTime,
                'date' => $formattedDate,
                'is_updated' => $isUpdatingPreviousOut,
            ],
        ], 200);
    }

    /**
     * Get attendance history for authenticated user
     */
    public function history(Request $request)
    {
        $user = $request->user();
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->toDateString());

        $records = Timesheet::where('idacct', $user->id)
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date', 'desc')
            ->get()
            ->map(function ($timesheet) {
                $totalHours = null;
                if ($timesheet->timein && $timesheet->timeout) {
                    $totalHours = Carbon::parse($timesheet->timein)->diffInHours(Carbon::parse($timesheet->timeout));
                }

                return [
                    'date' => $timesheet->date,
                    'day' => $timesheet->day,
                    'time_in' => $timesheet->timein ? Carbon::parse($timesheet->timein)->format('h:i A') : null,
                    'time_out' => $timesheet->timeout ? Carbon::parse($timesheet->timeout)->format('h:i A') : null,
                    'total_hours' => $totalHours,
                    'late' => $timesheet->late,
                    'undertime' => $timesheet->ut,
                ];
            });

        return response()->json([
            'status' => 200,
            'records' => $records,
        ], 200);
    }
}
