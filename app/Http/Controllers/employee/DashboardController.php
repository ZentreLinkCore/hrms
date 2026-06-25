<?php

namespace App\Http\Controllers\employee;

use App\Domain\Handlers\AccountLeave\HandleAccountLeave;
use App\Domain\Handlers\ApplicationStatus\HandleApplicationStatus;
use App\Domain\Handlers\HandleGlobal;
use App\Domain\Handlers\Shift\HandleShiftSchedule;
use App\Domain\Handlers\Timesheet\HandleTimesheetLogs;
use App\Domain\Queries\Holiday\HandleHolidayQuery;
use App\Domain\Queries\PayPeriod\HandlePayPeriodQuery;
use App\Http\Controllers\Controller;
use App\Models\AccountDetailVW;
use App\Models\AppAdjustment;
use App\Models\AppChangeShift;
use App\Models\AppLeave;
use App\Models\AppOfficialBusinessTrip;
use App\Models\AppOvertime;
use App\Models\PayPeriod;
use App\Models\Timesheet;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    /**
     * Get all dashboard data
     */
    public function index()
    {
        try {
            $userId = Auth::id();
            $today = date('Y-m-d');
            
            // Check if OT already filed for today
            $alreadyFiledOTToday = AppOvertime::where('idacct', $userId)
                ->where('date_from', $today)
                ->whereIn('status', [0, 1]) // Pending or Approved
                ->exists();
            
            $data = [
                'user' => $this->getUserData(),
                'cutoff_period' => $this->getCutoffPeriod(),
                'attendance' => $this->getTodayAttendance(),
                'banners' => $this->getBanners(),
                'recent_activities' => $this->getRecentActivities(),
                'available_ot_hours' => $alreadyFiledOTToday ? 0 : $this->getAvailableOTHours(),
                'already_filed_ot_today' => $alreadyFiledOTToday,
                'quick_stats' => $this->getQuickStats(),
                'payslip' => $this->getCurrentPayslipData($userId),
            ];

            return response()->json($data, 200);
        } catch (\Exception $e) {
            Log::error('Dashboard data fetch error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to fetch dashboard data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get user data
     */
    private function getUserData()
    {
        $user = AccountDetailVW::select(
            'id',
            'empid',
            'fname',
            'lname',
            'mname',
            'fullname',
            'email',
            'profile',
            'contact_number',
            'pos_id',
            'gender'
        )->where('id', Auth::id())->first();

        if (!$user) {
            return null;
        }

        // Get position name
        $positions = HandleGlobal::getFilterPosition();
        $positionName = '';
        if ($user->pos_id) {
            $values = array_column($positions, 'id');
            $index = array_search($user->pos_id, $values);
            if ($index !== false) {
                $positionName = $positions[$index]['text'];
            }
        }

        // Construct full URL for profile image
        $profileUrl = null;
        if ($user->profile) {
            $profileUrl = url($user->profile);
        }

        return [
            'id' => $user->id,
            'empid' => $user->empid,
            'fname' => $user->fname,
            'lname' => $user->lname,
            'mname' => $user->mname,
            'fullname' => $user->fullname,
            'email' => $user->email,
            'profile' => $profileUrl,
            'contact_number' => $user->contact_number,
            'position' => $positionName,
            'gender' => $user->gender,
        ];
    }

    /**
     * Get current cutoff period
     */
    private function getCutoffPeriod()
    {
        $period = HandlePayPeriodQuery::current_payperiod();
        
        if (!$period) {
            return null;
        }

        return [
            'id' => $period['id'] ?? null,
            'period_start' => $period['period_start'] ?? null,
            'period_end' => $period['period_end'] ?? null,
            'formatted' => $this->formatPeriod($period),
        ];
    }

    /**
     * Format period for display
     */
    private function formatPeriod($period)
    {
        if (!isset($period['period_start']) || !isset($period['period_end'])) {
            return 'N/A';
        }

        $start = new DateTime($period['period_start']);
        $end = new DateTime($period['period_end']);

        return $start->format('M d') . ' - ' . $end->format('M d, Y');
    }

    /**
     * Get today's attendance data
     */
    private function getTodayAttendance()
    {
        $today = date('Y-m-d');
        $userId = Auth::id();

        // Get today's timesheet logs
        $timeLogs = HandleTimesheetLogs::checkTimeLogs($today, $userId, 'attendance');
        
        // Get shift schedule
        $shift = HandleShiftSchedule::shiftSchedule($userId);
        $holiday = HandleHolidayQuery::getHolidays([
            'startDate' => $today,
            'endDate' => $today,
        ]);
        $dayOfWeek = date('l');
        $todayShift = $shift[$dayOfWeek] ?? null;

        $shiftStart = $todayShift['stime'] ?? '00:00:00';
        $shiftEnd = $todayShift['ftime'] ?? '00:00:00';
        $reghrs = $todayShift['reghrs'] ?? 8;

        // Process time logs
        $timeInLog = null;
        $timeInDate = null;
        $timeInFull = null;
        $timeOutLog = null;
        $timeOutDate = null;
        $timeOutFull = null;
        $isClockedIn = false;
        $workedHours = '0h 0m';
        $progressPercent = 0;
        $workingDay = true;
        $isRestdayFlg = $todayShift['type'] === 'Restday' ? true : false;
        $isHolidayTodayFlg = !empty($holiday) ? true : false;

        if($isRestdayFlg || $isHolidayTodayFlg) {
            $shiftStart = null;
            $shiftEnd = null;
            $reghrs = 0;
            $workingDay = false;
        }

        if ($timeLogs && isset($timeLogs['timelogs'])) {
            $logs = $timeLogs['timelogs'];
            
            if (isset($logs['timein']) && $logs['timein']) {
                $timeInLog = date('h:i A', strtotime($logs['timein']));
                $timeInDate = date('M d, Y', strtotime($logs['timein']));
                $timeInFull = $logs['timein'];
                $isClockedIn = true;
            }
            
            if (isset($logs['timeout']) && $logs['timeout']) {
                $timeOutLog = date('h:i A', strtotime($logs['timeout']));
                $timeOutDate = date('M d, Y', strtotime($logs['timeout']));
                $timeOutFull = $logs['timeout'];
                $isClockedIn = false;
            }

            // Calculate worked hours
            if (isset($logs['timein']) && $logs['timein']) {
                $timeIn = new DateTime($logs['timein']);
                $timeOut = isset($logs['timeout']) && $logs['timeout'] 
                    ? new DateTime($logs['timeout']) 
                    : new DateTime();

                $interval = $timeIn->diff($timeOut);
                $hours = $interval->h + ($interval->days * 24);
                $minutes = $interval->i;
                
                $workedHours = $hours . 'h ' . $minutes . 'm';
                
                // Calculate progress percentage
                $totalMinutes = ($hours * 60) + $minutes;
                $requiredMinutes = $reghrs * 60;
                $progressPercent = $requiredMinutes > 0 
                    ? min(100, round(($totalMinutes / $requiredMinutes) * 100)) 
                    : 0;
            }
        }

        return [
            'shift_start' => $shiftStart ? date('h:i A', strtotime($shiftStart)) : null,
            'shift_end' => $shiftEnd ? date('h:i A', strtotime($shiftEnd)) : null,
            'is_clocked_in' => $isClockedIn,
            'worked_hours' => $workedHours,
            'total_hours' => $reghrs . 'h',
            'progress_percent' => $progressPercent,
            'time_in_log' => $timeInLog,
            'time_in_date' => $timeInDate,
            'time_in_full' => $timeInFull,
            'time_out_log' => $timeOutLog,
            'time_out_date' => $timeOutDate,
            'time_out_full' => $timeOutFull,
            'shift_type' => $todayShift['type'] ?? 'Regular',
            'working_day' => $workingDay,
        ];
    }

    /**
     * Get banners (holidays, announcements, events)
     */
    private function getBanners()
    {
        $banners = [];

        // Get upcoming holidays
        $holidays = \App\Models\Holiday::where('date', '>=', date('Y-m-d'))
            ->where('date', '<=', date('Y-m-d', strtotime('+30 days')))
            ->orderBy('date', 'asc')
            ->limit(3)
            ->get();

        foreach ($holidays as $holiday) {
            $banners[] = [
                'type' => 'HOLIDAY',
                'title' => $holiday->name ?? 'Holiday',
                'date' => date('M d, Y', strtotime($holiday->date)),
                'image' => 'https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?w=400&h=200&fit=crop',
            ];
        }

        // Add payroll cutoff reminder if near cutoff
        $cutoff = HandlePayPeriodQuery::current_payperiod();
        if ($cutoff && isset($cutoff['period_end'])) {
            $daysUntilCutoff = (new DateTime($cutoff['period_end']))->diff(new DateTime())->days;
            if ($daysUntilCutoff <= 3) {
                array_unshift($banners, [
                    'type' => 'ADMIN',
                    'title' => 'Payroll Cutoff Reminder',
                    'date' => date('M d, Y', strtotime($cutoff['period_end'])),
                    'image' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=400&h=200&fit=crop',
                ]);
            }
        }

        // If no banners, add a default welcome banner
        if (empty($banners)) {
            $banners[] = [
                'type' => 'ADMIN',
                'title' => 'Welcome to HRMS',
                'date' => date('M d, Y'),
                'image' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?w=400&h=200&fit=crop',
            ];
        }

        return $banners;
    }

    /**
     * Get recent activities (applications, approvals, etc.)
     */
    private function getRecentActivities()
    {
        $activities = [];
        $userId = Auth::id();

        // Get recent application updates (last 7 days)
        $dateLimit = date('Y-m-d', strtotime('-7 days'));

        // Change Shift applications
        $changeShifts = AppChangeShift::where('idacct', $userId)
            ->where('updated_at', '>=', $dateLimit)
            ->orderBy('updated_at', 'desc')
            ->limit(3)
            ->get();

        foreach ($changeShifts as $cs) {
            $activities[] = $this->formatActivity(
                $cs->id,
                'Change Shift ' . $this->getStatusText($cs->status),
                'Change shift request for ' . date('M d, Y', strtotime($cs->date)),
                $cs->updated_at,
                $this->getActivityType($cs->status),
                'cs'
            );
        }

        // Attendance Adjustments
        $adjustments = AppAdjustment::where('idacct', $userId)
            ->where('updated_at', '>=', $dateLimit)
            ->orderBy('updated_at', 'desc')
            ->limit(3)
            ->get();

        foreach ($adjustments as $aa) {
            $activities[] = $this->formatActivity(
                $aa->id,
                'Attendance Adjustment ' . $this->getStatusText($aa->status),
                'Adjustment for ' . date('M d, Y', strtotime($aa->date)),
                $aa->updated_at,
                $this->getActivityType($aa->status),
                'aa'
            );
        }

        // Overtime applications
        $overtimes = AppOvertime::where('idacct', $userId)
            ->where('updated_at', '>=', $dateLimit)
            ->orderBy('updated_at', 'desc')
            ->limit(3)
            ->get();

        foreach ($overtimes as $ot) {
            $activities[] = $this->formatActivity(
                $ot->id,
                'Overtime ' . $this->getStatusText($ot->status),
                'OT request for ' . date('M d, Y', strtotime($ot->date_from)),
                $ot->updated_at,
                $this->getActivityType($ot->status),
                'ot'
            );
        }

        // Leave applications
        $leaves = AppLeave::where('idacct', $userId)
            ->where('updated_at', '>=', $dateLimit)
            ->orderBy('updated_at', 'desc')
            ->limit(3)
            ->get();

        foreach ($leaves as $leave) {
            $activities[] = $this->formatActivity(
                $leave->id,
                'Leave ' . $this->getStatusText($leave->status),
                'Leave from ' . date('M d', strtotime($leave->date_from)) . ' to ' . date('M d, Y', strtotime($leave->date_to)),
                $leave->updated_at,
                $this->getActivityType($leave->status),
                'leave'
            );
        }

        // Sort by time and limit to 5 most recent
        usort($activities, function($a, $b) {
            return strtotime($b['raw_time']) - strtotime($a['raw_time']);
        });

        return array_slice($activities, 0, 5);
    }

    /**
     * Format activity item
     */
    private function formatActivity($id, $title, $description, $updatedAt, $type, $appType)
    {
        return [
            'id' => $appType . '_' . $id,
            'title' => $title,
            'description' => $description,
            'time' => $this->timeAgo($updatedAt),
            'raw_time' => $updatedAt,
            'type' => $type,
            'app_type' => $appType,
            'icon' => $this->getActivityIcon($type),
        ];
    }

    /**
     * Get status text
     */
    private function getStatusText($status)
    {
        switch ($status) {
            case 0:
                return 'Pending';
            case 1:
                return 'Approved';
            case 2:
                return 'Declined';
            default:
                return 'Unknown';
        }
    }

    /**
     * Get activity type based on status
     */
    private function getActivityType($status)
    {
        switch ($status) {
            case 1:
                return 'approved';
            case 2:
                return 'declined';
            default:
                return 'pending';
        }
    }

    /**
     * Get activity icon
     */
    private function getActivityIcon($type)
    {
        switch ($type) {
            case 'approved':
                return 'checkmarkCircleOutline';
            case 'declined':
                return 'closeCircleOutline';
            case 'pending':
                return 'timeOutline';
            case 'warning':
                return 'alertCircleOutline';
            default:
                return 'informationCircleOutline';
        }
    }

    /**
     * Convert timestamp to human readable time ago
     */
    private function timeAgo($datetime)
    {
        $timestamp = strtotime($datetime);
        $diff = time() - $timestamp;

        if ($diff < 60) {
            return 'Just now';
        } elseif ($diff < 3600) {
            $mins = floor($diff / 60);
            return $mins . ' minute' . ($mins > 1 ? 's' : '') . ' ago';
        } elseif ($diff < 86400) {
            $hours = floor($diff / 3600);
            return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
        } elseif ($diff < 172800) {
            return 'Yesterday';
        } elseif ($diff < 604800) {
            $days = floor($diff / 86400);
            return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
        } else {
            return date('M d, Y', $timestamp);
        }
    }

    /**
     * Get available OT hours from timesheet
     */
    private function getAvailableOTHours()
    {
        $userId = Auth::id();
        $today = date('Y-m-d');
        
        // Get today's time logs
        $timeLogs = HandleTimesheetLogs::checkTimeLogs($today, $userId, 'ot');
        
        if (!$timeLogs || !isset($timeLogs['timelogs'])) {
            return 0;
        }

        $logs = $timeLogs['timelogs'];
        
        // Need timein and shift end time at minimum
        if (!isset($logs['timein']) || !$logs['timein'] || !isset($logs['ftime']) || !$logs['ftime']) {
            return 0;
        }

        // Calculate shift end time (include date!)
        $shiftEndTime = new DateTime($today . ' ' . $logs['ftime']);
        
        // Determine end time: use timeout if exists, otherwise use current time if past shift end
        $endTime = null;
        if (isset($logs['timeout']) && $logs['timeout']) {
            // User has clocked out
            $endTime = new DateTime($today . ' ' . $logs['timeout']);
        } else {
            // User still working - check if current time is past shift end
            $now = new DateTime();
            if ($now > $shiftEndTime) {
                // Past shift end - use current time for estimation
                $endTime = $now;
            } else {
                // Still within regular hours
                return 0;
            }
        }

        // Handle overnight shifts - if end time is "before" shift end, add a day
        if ($endTime < $shiftEndTime) {
            $endTime->modify('+1 day');
        }

        // Calculate OT hours
        $interval = $shiftEndTime->diff($endTime);
        $otHours = ($interval->days * 24) + $interval->h + ($interval->i / 60) + ($interval->s / 3600);

        // Only return if >= 1 hour
        return $otHours >= 1 ? round($otHours, 2) : 0;
    }

    /**
     * Get quick statistics
     */
    private function getQuickStats()
    {
        $userId = Auth::id();

        // Get pending applications count
        $pendingCS = AppChangeShift::where('idacct', $userId)
            ->where('status', 0)
            ->count();

        $pendingAA = AppAdjustment::where('idacct', $userId)
            ->where('status', 0)
            ->count();

        $pendingOT = AppOvertime::where('idacct', $userId)
            ->where('status', 0)
            ->count();

        $pendingLeave = AppLeave::where('idacct', $userId)
            ->where('status', 0)
            ->count();

        $pendingOBT = AppOfficialBusinessTrip::where('idacct', $userId)
            ->where('status', 0)
            ->count();

        // Get leave credits
        $leaveCredits = HandleAccountLeave::getLeaves($userId, true);

        return [
            'pending_applications' => $pendingCS + $pendingAA + $pendingOT + $pendingLeave + $pendingOBT,
            'pending_change_shift' => $pendingCS,
            'pending_adjustment' => $pendingAA,
            'pending_overtime' => $pendingOT,
            'pending_leave' => $pendingLeave,
            'pending_obt' => $pendingOBT,
            'leave_credits' => $leaveCredits,
        ];
    }

    /**
     * Calculate dynamic payslip metrics based on basic job salary
     */
    private function getCurrentPayslipData($userId)
    {
        $job = DB::table('accountjob')->where('idacct', $userId)->first();
        $monthlySalary = $job->salary ?? 2500.00; // default $2,500.00 monthly if null
        $basicSalary = round($monthlySalary / 2, 2); // Semi-monthly basic pay

        // Allowances (e.g. fixed food + trans allowance, say 10% of basic pay)
        $allowances = round($basicSalary * 0.12, 2);

        // Deductions (e.g. SSS/Philhealth + withholding tax, say 8% of basic pay)
        $deductions = round($basicSalary * 0.08, 2);

        // Net Pay formula
        $netPay = round($basicSalary + $allowances - $deductions, 2);

        // Cutoff period description
        $period = $this->getCutoffPeriod();
        $payPeriodText = $period['formatted'] ?? 'Current Pay Period';

        return [
            'pay_period' => $payPeriodText,
            'monthly_salary' => $monthlySalary,
            'basic_salary' => $basicSalary,
            'allowances' => $allowances,
            'deductions' => $deductions,
            'net_pay' => $netPay,
        ];
    }

    /**
     * Refresh dashboard (for pull to refresh)
     */
    public function refresh()
    {
        return $this->index();
    }
}
