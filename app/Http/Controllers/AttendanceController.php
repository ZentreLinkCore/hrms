<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Timesheet;
use App\Models\AccountJob;
use App\Models\UserBiometricDevice;
use App\Models\BiometricAuthLog;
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

        // Get today's timesheet record
        $timesheet = Timesheet::where('idacct', $user->id)
            ->whereDate('date', $today)
            ->first();

        $hasTimedIn = false;
        $needsReset = false;

        // Check if 16 hours have passed since time in (shift reset logic)
        if ($timesheet && $timesheet->timein && !$timesheet->timeout) {
            $timeInDateTime = $timesheet->date->copy()->setTimeFromTimeString($timesheet->timein);
            $hoursSinceTimeIn = $timeInDateTime->diffInHours(Carbon::now());

            // If more than 16 hours have passed, consider it a new day (reset)
            if ($hoursSinceTimeIn >= 16) {
                $needsReset = true;
                $hasTimedIn = false; // Allow time in for new day
            } else {
                $hasTimedIn = true;
            }
        } else {
            $hasTimedIn = $timesheet && $timesheet->timein !== null;
        }

        return response()->json([
            'status' => 200,
            'has_timed_in' => $hasTimedIn,
            'needs_reset' => $needsReset,
            'time_in' => $timesheet && $timesheet->timein ? Carbon::parse($timesheet->timein)->format('h:i A') : null,
            'time_out' => $timesheet && $timesheet->timeout ? Carbon::parse($timesheet->timeout)->format('h:i A') : null,
            'time_in_raw' => $timesheet?->timein,
            'time_out_raw' => $timesheet?->timeout,
        ], 200);
    }

    /**
     * Record time in/out via biometric
     */
    public function record(Request $request)
    {
        $request->validate([
            'device_id' => 'required|string',
            'type' => 'required|in:time_in,time_out',
            'timestamp' => 'nullable|date',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $user = $request->user();
        $now = $request->timestamp ? Carbon::parse($request->timestamp) : Carbon::now();

        // Verify THIS SPECIFIC device is registered for biometric
        $device = UserBiometricDevice::where('user_id', $user->id)
            ->where('device_id', $request->device_id)
            ->where('is_active', true)
            ->first();

        if (!$device) {
            return response()->json([
                'status' => 401,
                'message' => 'This device is not registered for biometric attendance. Please use your registered device or register this device first.',
                'error_code' => 'DEVICE_NOT_REGISTERED',
            ], 401);
        }

        // Check if already timed in/out today
        $today = Carbon::today();

        // Get or create today's timesheet record
        $timesheet = Timesheet::where('idacct', $user->id)
            ->whereDate('date', $today)
            ->first();

        // For time_in, check if already timed in without time out
        if ($request->type === 'time_in') {
            if ($timesheet && $timesheet->timein && !$timesheet->timeout) {
                // Check if 16 hours have passed since time in
                $timeInDateTime = $timesheet->date->copy()->setTimeFromTimeString($timesheet->timein);
                $hoursSinceTimeIn = $timeInDateTime->diffInHours(Carbon::now());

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
        }

        // Create or update timesheet record
        if (!$timesheet) {
            // Get shift from accountjob
            $accountJob = AccountJob::where('idacct', $user->id)->first();
            $shiftId = $accountJob?->wshift ?? 0;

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
        if ($request->type === 'time_in') {
            $timesheet->update([
                'date_in' => $now->toDateString(),
                'timein' => $now->toTimeString(),
                'locationin' => $location,
            ]);
        } else {
            $timesheet->update([
                'date_out' => $now->toDateString(),
                'timeout' => $now->toTimeString(),
                'locationout' => $location,
            ]);
        }

        // Log the biometric action
        BiometricAuthLog::logAction(
            $user->id,
            $request->device_id,
            'attendance_' . $request->type,
            null,
            $request->ip(),
            $request->userAgent()
        );

        // Update device last used
        $device->update(['last_used_at' => $now]);

        return response()->json([
            'status' => 200,
            'message' => $request->type === 'time_in' ? 'Time In recorded successfully' : 'Time Out recorded successfully',
            'record' => [
                'type' => $request->type,
                'time' => $now->format('h:i A'),
                'date' => $now->format('Y-m-d'),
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
