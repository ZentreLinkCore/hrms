<?php

namespace App\Queries\Employee;

use App\Queries\Query;
use App\Models\Account;
use App\Models\AccountDetailVW;
use App\Models\AccountJob;
use App\Models\AppLeave;
use App\Models\AppOvertime;
use App\Models\AppChangeShift;
use App\Models\AppAdjustment;
use App\Models\AppOfficialBusinessTrip;
use App\Models\ApproverMatrix;
use App\Models\PayrollRunDetail;
use App\Models\Holiday;
use App\Models\PayrollLoan;
use App\Models\PayPeriod;
use App\Models\Announcement;
use App\Models\Timesheet;
use App\Handlers\AccountLeave\HandleAccountLeave;
use App\Handlers\HandleGlobal;
use App\Handlers\Timesheet\HandleTimesheetLogs;
use App\Handlers\Shift\HandleShiftSchedule;
use App\Queries\Holiday\HandleHolidayQuery;
use App\Queries\PayPeriod\HandlePayPeriodQuery;
use App\Queries\Employee\GetEmployeeYearToDateQuery;
use App\Queries\Employee\GetEmployeeLoansQuery;
use App\Queries\Employee\GetAnnouncementsQuery;
use DateTime;
use Exception;
use Illuminate\Support\Facades\DB;

class GetEmployeeDashboardQuery extends Query
{
    /**
     * Aggregated employee dashboard data payload.
     *
     * @param array $params ['idacct' => int]
     * @return array
     * @throws Exception
     */
    public static function execute($params = []): array
    {
        $idacct = $params['idacct'] ?? \Illuminate\Support\Facades\Auth::id();
        if (!$idacct) {
            throw new Exception("Unauthenticated user.");
        }

        $user = AccountDetailVW::where('id', $idacct)->first();
        if (!$user) {
            throw new Exception("Employee account not found.");
        }

        $today = date('Y-m-d');

        return [
            'user'                  => self::buildUserProfile($user),
            'cutoff_period'         => self::buildCutoffPeriod(),
            'attendance'            => self::buildAttendanceData($idacct, $today),
            'metrics'               => self::buildKpiMetrics($idacct, $today),
            'recent_applications'   => self::buildRecentApplications($idacct, $user),
            'latest_payslip'        => self::buildLatestPayslip($idacct),
            'ytd_summary'           => self::buildYtdSummary($idacct),
            'schedule_preview'      => self::buildSchedulePreview($idacct, $today),
            'upcoming_holidays'     => self::buildUpcomingHolidays($today),
            'announcements'         => self::buildAnnouncements($user),
            'banners'               => self::buildBanners($user, $today),
            'recent_activities'     => self::buildRecentActivities($idacct, $user),
            'unread_messages_count' => 0,
        ];
    }

    /**
     * Build User Profile representation
     */
    protected static function buildUserProfile($user): array
    {
        $positions = HandleGlobal::getFilterPosition();
        $positionName = '';
        if (!empty($user->pos_id)) {
            $values = array_column($positions, 'id');
            $index = array_search($user->pos_id, $values);
            if ($index !== false) {
                $positionName = $positions[$index]['text'];
            }
        }

        $profile = !empty($user->profile) ? (string) $user->profile : null;

        return [
            'id'             => (int) $user->id,
            'empid'          => (string) ($user->empid ?? ''),
            'fname'          => (string) ($user->fname ?? ''),
            'lname'          => (string) ($user->lname ?? ''),
            'mname'          => $user->mname ? (string) $user->mname : null,
            'fullname'       => (string) ($user->fullname ?? trim(($user->fname ?? '') . ' ' . ($user->lname ?? ''))),
            'email'          => (string) ($user->email ?? ''),
            'profile'        => $profile,
            'contact_number' => $user->contact_number ? (string) $user->contact_number : null,
            'position'       => $positionName ?: 'Regular Employee',
            'gender'         => $user->gender ? (string) $user->gender : null,
        ];
    }

    /**
     * Build Current Cutoff Period
     */
    protected static function buildCutoffPeriod(): array
    {
        $period = HandlePayPeriodQuery::current_payperiod();

        if (!$period) {
            $start = date('Y-m-01');
            $end = date('Y-m-15');
            return [
                'id'           => null,
                'period_start' => $start,
                'period_end'   => $end,
                'formatted'    => date('M 01', strtotime($start)) . ' - ' . date('M 15, Y', strtotime($end)),
                'paydate'      => date('Y-m-20'),
            ];
        }

        $startStr = $period['period_start'] ?? null;
        $endStr = $period['period_end'] ?? null;
        $formatted = 'Current Pay Period';

        if ($startStr && $endStr) {
            $start = new DateTime($startStr);
            $end = new DateTime($endStr);
            $formatted = $start->format('M d') . ' - ' . $end->format('M d, Y');
        }

        return [
            'id'           => isset($period['id']) ? (int) $period['id'] : null,
            'period_start' => $startStr,
            'period_end'   => $endStr,
            'formatted'    => $formatted,
            'paydate'      => $period['paydate'] ?? null,
        ];
    }

    /**
     * Build Real-Time Today Attendance Data
     */
    protected static function buildAttendanceData(int $idacct, string $today): array
    {
        $timeLogs = HandleTimesheetLogs::checkTimeLogs($today, $idacct, 'attendance');
        $shift = HandleShiftSchedule::shiftSchedule($idacct);
        $holiday = HandleHolidayQuery::getHolidays([
            'startDate' => $today,
            'endDate'   => $today,
        ]);

        $dayOfWeek = date('l', strtotime($today));
        $todayShift = $shift[$dayOfWeek] ?? null;

        $shiftStart = $todayShift['stime'] ?? '08:00:00';
        $shiftEnd = $todayShift['ftime'] ?? '17:00:00';
        $shiftType = $todayShift['type'] ?? 'Regular';
        $reghrs = isset($todayShift['reghrs']) ? (float) $todayShift['reghrs'] : 8.0;

        $isRestdayFlg = ($shiftType === 'Restday');

        $todayHoliday = null;
        if ($holiday instanceof \Illuminate\Support\Collection) {
            $todayHoliday = $holiday->get($today);
        } elseif (is_array($holiday)) {
            $todayHoliday = $holiday[$today] ?? null;
        }

        $isHolidayTodayFlg = !empty($todayHoliday);
        $workingDay = true;
        $holidayName = null;

        if ($isHolidayTodayFlg) {
            $holidayName = $todayHoliday['name'] ?? $todayHoliday['title'] ?? null;
        }

        if ($isRestdayFlg || $isHolidayTodayFlg) {
            $shiftStart = null;
            $shiftEnd = null;
            $reghrs = 0;
            $workingDay = false;
        }

        $timeInLog = null;
        $timeInDate = null;
        $timeInFull = null;
        $timeOutLog = null;
        $timeOutDate = null;
        $timeOutFull = null;
        $isClockedIn = false;
        $workedHours = '0h 0m';
        $progressPercent = 0;

        if ($timeLogs && isset($timeLogs['timelogs'])) {
            $logs = $timeLogs['timelogs'];

            if (!empty($logs['timein'])) {
                $timeInLog = date('h:i A', strtotime($logs['timein']));
                $timeInDate = date('M d, Y', strtotime($logs['timein']));
                $timeInFull = $logs['timein'];
                $isClockedIn = true;
            }

            if (!empty($logs['timeout'])) {
                $timeOutLog = date('h:i A', strtotime($logs['timeout']));
                $timeOutDate = date('M d, Y', strtotime($logs['timeout']));
                $timeOutFull = $logs['timeout'];
                $isClockedIn = false;
            }

            if (!empty($logs['timein'])) {
                $timeIn = new DateTime($logs['timein']);
                $timeOut = (!empty($logs['timeout'])) ? new DateTime($logs['timeout']) : new DateTime();

                $interval = $timeIn->diff($timeOut);
                $hours = $interval->h + ($interval->days * 24);
                $minutes = $interval->i;

                $workedHours = $hours . 'h ' . $minutes . 'm';

                $totalMinutes = ($hours * 60) + $minutes;
                $requiredMinutes = $reghrs * 60;
                $progressPercent = $requiredMinutes > 0
                    ? min(100, (int) round(($totalMinutes / $requiredMinutes) * 100))
                    : 0;
            }
        }

        return [
            'shift_start'      => $shiftStart ? date('h:i A', strtotime($shiftStart)) : null,
            'shift_end'        => $shiftEnd ? date('h:i A', strtotime($shiftEnd)) : null,
            'shift_type'       => $shiftType,
            'is_clocked_in'    => $isClockedIn,
            'worked_hours'     => $workedHours,
            'total_hours'      => $reghrs . 'h',
            'progress_percent' => $progressPercent,
            'time_in_log'      => $timeInLog,
            'time_in_date'     => $timeInDate,
            'time_in_full'     => $timeInFull,
            'time_out_log'     => $timeOutLog,
            'time_out_date'    => $timeOutDate,
            'time_out_full'    => $timeOutFull,
            'working_day'      => $workingDay,
            'is_restday'       => $isRestdayFlg,
            'is_holiday'       => $isHolidayTodayFlg,
            'holiday_name'     => $holidayName,
        ];
    }

    /**
     * Build Executive KPI Metrics & Leave Balances
     */
    protected static function buildKpiMetrics(int $idacct, string $today): array
    {
        // 1. Leave credits and balance
        $leaveData = HandleAccountLeave::getLeaves($idacct);
        $leaveList = $leaveData['data'] ?? [];
        $totalLeaveBalance = 0;

        $leaveCredits = array_map(function ($item) use (&$totalLeaveBalance) {
            $bal = (float) ($item['balance'] ?? 0);
            $totalLeaveBalance += $bal;
            return [
                'id'        => $item['id'] ?? null,
                'leavetype' => (string) ($item['leavetype'] ?? 'Leave'),
                'entitle'   => (float) ($item['entitle'] ?? 0),
                'balance'   => $bal,
                'used'      => (float) ($item['used'] ?? 0),
                'pending'   => (float) ($item['pending'] ?? 0),
            ];
        }, $leaveList);

        // 2. Pending applications
        $pendingLeave = AppLeave::where('idacct', $idacct)->where('status', 0)->count();
        $pendingOT = AppOvertime::where('idacct', $idacct)->where('status', 0)->count();
        $pendingCS = AppChangeShift::where('idacct', $idacct)->where('status', 0)->count();
        $pendingAA = AppAdjustment::where('idacct', $idacct)->where('status', 0)->count();
        $pendingOBT = AppOfficialBusinessTrip::where('idacct', $idacct)->where('status', 0)->count();
        $pendingTotal = $pendingLeave + $pendingOT + $pendingCS + $pendingAA + $pendingOBT;

        // Approved & Declined totals across all request types
        $approvedTotal = AppLeave::where('idacct', $idacct)->where('status', 1)->count()
            + AppOvertime::where('idacct', $idacct)->where('status', 1)->count()
            + AppChangeShift::where('idacct', $idacct)->where('status', 1)->count()
            + AppAdjustment::where('idacct', $idacct)->where('status', 1)->count()
            + AppOfficialBusinessTrip::where('idacct', $idacct)->where('status', 1)->count();

        $declinedTotal = AppLeave::where('idacct', $idacct)->where('status', 2)->count()
            + AppOvertime::where('idacct', $idacct)->where('status', 2)->count()
            + AppChangeShift::where('idacct', $idacct)->where('status', 2)->count()
            + AppAdjustment::where('idacct', $idacct)->where('status', 2)->count()
            + AppOfficialBusinessTrip::where('idacct', $idacct)->where('status', 2)->count();

        // 3. Active loans
        $activeLoans = PayrollLoan::where('idacct', $idacct)->where('status', 1)->get();
        $activeLoanBalance = (float) $activeLoans->sum('balance');
        $monthlyLoanDeduction = (float) $activeLoans->sum('amort_amount');
        $activeLoansCount = $activeLoans->count();

        // 4. Overtime availability check
        $alreadyFiledOT = AppOvertime::where('idacct', $idacct)
            ->where('date_from', $today)
            ->whereIn('status', [0, 1])
            ->exists();

        $availableOtHours = 0;
        if (!$alreadyFiledOT) {
            $timeLogs = HandleTimesheetLogs::checkTimeLogs($today, $idacct, 'ot');
            if ($timeLogs && isset($timeLogs['timelogs'])) {
                $logs = $timeLogs['timelogs'];
                if (!empty($logs['timein']) && !empty($logs['ftime'])) {
                    $shiftEndTime = new DateTime($today . ' ' . $logs['ftime']);
                    $now = new DateTime();
                    $endTime = !empty($logs['timeout']) ? new DateTime($today . ' ' . $logs['timeout']) : ($now > $shiftEndTime ? $now : null);

                    if ($endTime && $endTime > $shiftEndTime) {
                        $interval = $shiftEndTime->diff($endTime);
                        $calcOt = ($interval->days * 24) + $interval->h + ($interval->i / 60);
                        if ($calcOt >= 1) {
                            $availableOtHours = round($calcOt, 2);
                        }
                    }
                }
            }
        }

        return [
            'total_leave_balance'    => round($totalLeaveBalance, 1),
            'leave_credits'          => $leaveCredits,
            'pending_total'          => $pendingTotal,
            'pending_leave'          => $pendingLeave,
            'pending_overtime'       => $pendingOT,
            'pending_change_shift'   => $pendingCS,
            'pending_adjustment'     => $pendingAA,
            'pending_obt'            => $pendingOBT,
            'approved_total'         => $approvedTotal,
            'declined_total'         => $declinedTotal,
            'active_loan_balance'    => $activeLoanBalance,
            'monthly_loan_deduction' => $monthlyLoanDeduction,
            'active_loans_count'     => $activeLoansCount,
            'available_ot_hours'     => $availableOtHours,
        ];
    }

    /**
     * Resolve human-readable approver name from approvers column or matrix
     */
    protected static function resolveApproverName($approvers, $user = null): string
    {
        if (empty($approvers)) {
            if ($user) {
                try {
                    $matrix = ApproverMatrix::getApprovers($user);
                    if (!empty($matrix) && !empty($matrix->approverList) && $matrix->approverList->isNotEmpty()) {
                        $first = $matrix->approverList->first();
                        $approverId = $first['approver'] ?? null;
                        if ($approverId) {
                            $acc = Account::select('fname', 'lname', 'mname')->where('id', $approverId)->first();
                            if ($acc) {
                                return trim($acc->fname . ' ' . ($acc->mname ? $acc->mname . ' ' : '') . $acc->lname);
                            }
                        }
                    }
                } catch (Exception $e) {
                    // Fallback to default
                }
            }
            return 'Pending Assignment';
        }

        // Try standard HandleGlobal approver resolver
        $resolved = HandleGlobal::getApproverName($approvers);
        if (!empty($resolved)) {
            return $resolved;
        }

        // If it's already a plain string and not JSON
        if (is_string($approvers) && !str_starts_with(trim($approvers), '[') && !str_starts_with(trim($approvers), '{')) {
            return trim($approvers);
        }

        // If JSON array/object with various approver keys
        $decoded = is_array($approvers) ? $approvers : json_decode($approvers, true);
        if (is_array($decoded) && count($decoded) > 0) {
            foreach ($decoded as $item) {
                if (is_array($item)) {
                    if (!empty($item['name']) || !empty($item['fullname']) || !empty($item['approver_name'])) {
                        return (string) ($item['name'] ?? $item['fullname'] ?? $item['approver_name']);
                    }
                    $approverId = $item['approver'] ?? $item['approver_id'] ?? $item['idacct'] ?? $item['id'] ?? null;
                    if ($approverId) {
                        $acc = Account::select('fname', 'lname', 'mname')->where('id', $approverId)->first();
                        if ($acc) {
                            return trim($acc->fname . ' ' . ($acc->mname ? $acc->mname . ' ' : '') . $acc->lname);
                        }
                    }
                }
            }
        }

        return 'Pending Assignment';
    }

    /**
     * Build Recent Applications Pipeline
     */
    protected static function buildRecentApplications(int $idacct, $user = null): array
    {
        $applications = [];

        // 1. Leaves
        $leaves = AppLeave::where('app_leave.idacct', $idacct)
            ->leftJoin('leaves', 'app_leave.idleave', '=', 'leaves.id')
            ->select('app_leave.*', 'leaves.type as leave_type_name', 'leaves.alias as leave_alias')
            ->orderBy('app_leave.id', 'desc')
            ->limit(10)
            ->get();

        foreach ($leaves as $item) {
            $leaveTypeStr = $item->leave_type_name ?: ($item->leave_alias ? ($item->leave_alias . ' Leave') : 'Leave Application');
            if ($item->leave_alias && $item->leave_type_name && !str_contains(strtolower($item->leave_type_name), strtolower($item->leave_alias))) {
                $leaveTypeStr = "{$item->leave_type_name} ({$item->leave_alias})";
            }
            $applications[] = [
                'id'           => (int) $item->id,
                'type'         => 'leave',
                'str_type'     => $leaveTypeStr,
                'docnumber'    => (string) ($item->docnumber ?? ('LV-' . str_pad($item->id, 5, '0', STR_PAD_LEFT))),
                'date'         => $item->date ? date('Y-m-d', strtotime($item->date)) : date('Y-m-d', strtotime($item->created_at)),
                'date_applied' => $item->created_at ? $item->created_at->format('M d, Y') : '',
                'status'       => (int) ($item->status ?? 0),
                'remarks'      => $item->remarks,
                'approver'     => self::resolveApproverName($item->approvers, $user),
                'date_approve' => $item->date_approve ?? null,
                'cancel_at'    => $item->cancel_at ?? null,
                'hrs'          => $item->hrs ?? 8,
                'leave_type'   => $leaveTypeStr,
                'raw_date'     => $item->created_at ? $item->created_at->toDateTimeString() : date('Y-m-d H:i:s'),
            ];
        }

        // 2. Overtime
        $overtimes = AppOvertime::where('idacct', $idacct)
            ->orderBy('id', 'desc')
            ->limit(10)
            ->get();

        foreach ($overtimes as $item) {
            $applications[] = [
                'id'           => (int) $item->id,
                'type'         => 'ot',
                'str_type'     => 'Overtime',
                'docnumber'    => (string) ($item->docnumber ?? ('OT-' . str_pad($item->id, 5, '0', STR_PAD_LEFT))),
                'date'         => $item->date_from ? date('Y-m-d', strtotime($item->date_from)) : date('Y-m-d', strtotime($item->created_at)),
                'date_applied' => $item->created_at ? $item->created_at->format('M d, Y') : '',
                'status'       => (int) ($item->status ?? 0),
                'remarks'      => $item->remarks,
                'approver'     => self::resolveApproverName($item->approvers, $user),
                'date_approve' => $item->date_approve ?? null,
                'cancel_at'    => $item->cancel_at ?? null,
                'stime'        => $item->stime ? date('h:i A', strtotime($item->stime)) : null,
                'etime'        => $item->etime ? date('h:i A', strtotime($item->etime)) : null,
                'planhrs'      => $item->planhrs ?? $item->hrs ?? 0,
                'hrs'          => $item->hrs ?? $item->planhrs ?? 0,
                'raw_date'     => $item->created_at ? $item->created_at->toDateTimeString() : date('Y-m-d H:i:s'),
            ];
        }

        // 3. Change Shift
        $changeShifts = AppChangeShift::where('app_shift.idacct', $idacct)
            ->leftJoin('shift as new_shift', 'app_shift.newshiftid', '=', 'new_shift.id')
            ->leftJoin('shift as old_shift', 'app_shift.oldshiftid', '=', 'old_shift.id')
            ->select(
                'app_shift.*',
                'new_shift.type as new_shift_type',
                'new_shift.stime as new_shift_stime',
                'new_shift.ftime as new_shift_ftime',
                'old_shift.type as old_shift_type',
                'old_shift.stime as old_shift_stime',
                'old_shift.ftime as old_shift_ftime'
            )
            ->orderBy('app_shift.id', 'desc')
            ->limit(10)
            ->get();

        $formatShiftStr = function ($type, $stime, $ftime) {
            if (!$type && !$stime) return 'Regular Shift (8:00 AM - 5:00 PM)';
            $timeStr = '';
            if ($stime && $ftime) {
                $timeStr = ' (' . date('g:i A', strtotime($stime)) . ' - ' . date('g:i A', strtotime($ftime)) . ')';
            }
            return ($type ?: 'Custom Shift') . $timeStr;
        };

        foreach ($changeShifts as $item) {
            $oldShiftStr = $formatShiftStr($item->old_shift_type, $item->old_shift_stime, $item->old_shift_ftime);
            $newShiftStr = $formatShiftStr($item->new_shift_type, $item->new_shift_stime, $item->new_shift_ftime);

            $applications[] = [
                'id'           => (int) $item->id,
                'type'         => 'cs',
                'str_type'     => 'Change Shift',
                'docnumber'    => (string) ($item->docnumber ?? ('CS-' . str_pad($item->id, 5, '0', STR_PAD_LEFT))),
                'date'         => $item->date ? date('Y-m-d', strtotime($item->date)) : date('Y-m-d', strtotime($item->created_at)),
                'date_applied' => $item->created_at ? $item->created_at->format('M d, Y') : '',
                'status'       => (int) ($item->status ?? 0),
                'remarks'      => $item->remarks,
                'approver'     => self::resolveApproverName($item->approvers, $user),
                'date_approve' => $item->date_approve ?? null,
                'cancel_at'    => $item->cancel_at ?? null,
                'old_shift'    => $oldShiftStr,
                'new_shift'    => $newShiftStr,
                'raw_date'     => $item->created_at ? $item->created_at->toDateTimeString() : date('Y-m-d H:i:s'),
            ];
        }

        // 4. Attendance Adjustments
        $adjustments = AppAdjustment::where('idacct', $idacct)
            ->orderBy('id', 'desc')
            ->limit(10)
            ->get();

        foreach ($adjustments as $item) {
            $applications[] = [
                'id'           => (int) $item->id,
                'type'         => 'aa',
                'str_type'     => 'Attendance Adjustment',
                'docnumber'    => (string) ($item->docnumber ?? ('AA-' . str_pad($item->id, 5, '0', STR_PAD_LEFT))),
                'date'         => $item->date ? date('Y-m-d', strtotime($item->date)) : date('Y-m-d', strtotime($item->created_at)),
                'date_applied' => $item->created_at ? $item->created_at->format('M d, Y') : '',
                'status'       => (int) ($item->status ?? 0),
                'remarks'      => $item->remarks,
                'approver'     => self::resolveApproverName($item->approvers, $user),
                'date_approve' => $item->date_approve ?? null,
                'cancel_at'    => $item->cancel_at ?? null,
                'timein'       => $item->stime ? date('h:i A', strtotime($item->stime)) : null,
                'timeout'      => $item->etime ? date('h:i A', strtotime($item->etime)) : null,
                'hrs'          => $item->hrs ?? 8,
                'raw_date'     => $item->created_at ? $item->created_at->toDateTimeString() : date('Y-m-d H:i:s'),
            ];
        }

        // 5. Official Business Trip
        $trips = AppOfficialBusinessTrip::where('idacct', $idacct)
            ->orderBy('id', 'desc')
            ->limit(10)
            ->get();

        foreach ($trips as $item) {
            $applications[] = [
                'id'           => (int) $item->id,
                'type'         => 'obt',
                'str_type'     => 'Official Business Trip',
                'docnumber'    => (string) ($item->docnumber ?? ('OBT-' . str_pad($item->id, 5, '0', STR_PAD_LEFT))),
                'date'         => $item->date ? date('Y-m-d', strtotime($item->date)) : date('Y-m-d', strtotime($item->created_at)),
                'date_applied' => $item->created_at ? $item->created_at->format('M d, Y') : '',
                'status'       => (int) ($item->status ?? 0),
                'remarks'      => $item->remarks,
                'approver'     => self::resolveApproverName($item->approvers, $user),
                'date_approve' => $item->date_approve ?? null,
                'cancel_at'    => $item->cancel_at ?? null,
                'stime'        => $item->stime ? date('h:i A', strtotime($item->stime)) : null,
                'etime'        => $item->etime ? date('h:i A', strtotime($item->etime)) : null,
                'hrs'          => $item->hrs ?? 8,
                'obt_type'     => $item->obt_type ?? 'Client Meeting',
                'raw_date'     => $item->created_at ? $item->created_at->toDateTimeString() : date('Y-m-d H:i:s'),
            ];
        }

        // Sort by raw_date desc
        usort($applications, function ($a, $b) {
            return strtotime($b['raw_date']) - strtotime($a['raw_date']);
        });

        // Strip temporary raw_date key and limit to 10 most recent
        return array_map(function ($app) {
            unset($app['raw_date']);
            return $app;
        }, array_slice($applications, 0, 10));
    }

    /**
     * Build Latest Payslip Financial Summary
     */
    protected static function buildLatestPayslip(int $idacct): array
    {
        // 1. Try to fetch the latest released payroll run detail
        $latestDetail = PayrollRunDetail::query()
            ->join('payroll_run', 'payroll_run_detail.idpayrun', '=', 'payroll_run.id')
            ->join('payroll_period', 'payroll_run.idpayperiod', '=', 'payroll_period.id')
            ->where('payroll_run_detail.idacct', $idacct)
            ->whereNotNull('payroll_run_detail.released_at')
            ->select(
                'payroll_run_detail.*',
                'payroll_period.period_start',
                'payroll_period.period_end',
                'payroll_period.paydate',
                'payroll_period.status as period_status'
            )
            ->orderBy('payroll_period.period_start', 'desc')
            ->first();

        // If no released payslip, check if there's any processed run detail
        if (!$latestDetail) {
            $latestDetail = PayrollRunDetail::query()
                ->join('payroll_run', 'payroll_run_detail.idpayrun', '=', 'payroll_run.id')
                ->join('payroll_period', 'payroll_run.idpayperiod', '=', 'payroll_period.id')
                ->where('payroll_run_detail.idacct', $idacct)
                ->where('payroll_period.pay_process_status', 1)
                ->select(
                    'payroll_run_detail.*',
                    'payroll_period.period_start',
                    'payroll_period.period_end',
                    'payroll_period.paydate',
                    'payroll_period.status as period_status'
                )
                ->orderBy('payroll_period.period_start', 'desc')
                ->first();
        }

        if ($latestDetail) {
            $start = new DateTime($latestDetail->period_start);
            $end = new DateTime($latestDetail->period_end);
            $payPeriod = $start->format('M d') . ' - ' . $end->format('M d, Y');

            $grossPay = (float) ($latestDetail->gross_pay ?? 0);
            $deductions = (float) ($latestDetail->total_deductions ?? (($latestDetail->withholding_tax ?? 0) + ($latestDetail->sss ?? 0) + ($latestDetail->philhealth ?? 0) + ($latestDetail->pagibig ?? 0)));
            $netPay = (float) ($latestDetail->net_pay ?? ($grossPay - $deductions));
            $basicSalary = (float) ($latestDetail->basic_pay ?? round($grossPay * 0.85, 2));
            $allowances = (float) ($latestDetail->adjustments ?? max(0, round($grossPay - $basicSalary, 2)));

            return [
                'id'           => (int) $latestDetail->id,
                'pay_period'   => $payPeriod,
                'paydate'      => $latestDetail->paydate ? date('M d, Y', strtotime($latestDetail->paydate)) : date('M d, Y'),
                'gross_pay'    => round($grossPay, 2),
                'deductions'   => round($deductions, 2),
                'net_pay'      => round($netPay, 2),
                'basic_salary' => round($basicSalary, 2),
                'allowances'   => round($allowances, 2),
                'status'       => !empty($latestDetail->released_at) ? 'Processed' : 'Draft',
            ];
        }

        // 2. Fallback to basic salary calculation from accountjob
        $job = DB::table('accountjob')->where('idacct', $idacct)->first();
        $monthlySalary = $job && isset($job->salary) ? (float) $job->salary : 25000.00;
        $basicSalary = round($monthlySalary / 2, 2);
        $allowances = round($basicSalary * 0.12, 2);
        $deductions = round($basicSalary * 0.08, 2);
        $netPay = round($basicSalary + $allowances - $deductions, 2);
        $grossPay = round($basicSalary + $allowances, 2);

        // For payslip fallback, use the latest processed/closed period (e.g. Mar 01 - Mar 15 if status = 1)
        $latestClosedPeriod = PayPeriod::where('status', 1)
            ->orWhere('pay_process_status', 1)
            ->orderBy('period_start', 'desc')
            ->first();

        if ($latestClosedPeriod) {
            $start = new DateTime($latestClosedPeriod->period_start);
            $end = new DateTime($latestClosedPeriod->period_end);
            $formattedPeriod = $start->format('M d') . ' - ' . $end->format('M d, Y');
            $paydate = $latestClosedPeriod->paydate ? date('M d, Y', strtotime($latestClosedPeriod->paydate)) : date('M 20, Y');
        } else {
            $cutoff = self::buildCutoffPeriod();
            $formattedPeriod = $cutoff['formatted'];
            $paydate = $cutoff['paydate'] ? date('M d, Y', strtotime($cutoff['paydate'])) : date('M 20, Y');
        }

        return [
            'id'           => null,
            'pay_period'   => $formattedPeriod,
            'paydate'      => $paydate,
            'gross_pay'    => $grossPay,
            'deductions'   => $deductions,
            'net_pay'      => $netPay,
            'basic_salary' => $basicSalary,
            'allowances'   => $allowances,
            'status'       => 'Estimated',
        ];
    }

    /**
     * Build Year-to-Date Financial Summary
     */
    protected static function buildYtdSummary(int $idacct): array
    {
        $currentYear = (int) date('Y');

        try {
            $ytdData = GetEmployeeYearToDateQuery::execute(['idacct' => $idacct, 'year' => $currentYear]);
            $totals = $ytdData['summary'] ?? $ytdData['annual_totals'] ?? [];

            $gross = (float) ($totals['gross'] ?? $totals['total_gross_income'] ?? 0);
            $nonTaxable = (float) ($totals['nonTaxable'] ?? $totals['non_taxable_earnings'] ?? 0);
            $taxable = max(0, round($gross - $nonTaxable, 2));
            $taxWithheld = (float) ($totals['taxes'] ?? $totals['total_tax_withheld'] ?? 0);
            $sss = (float) ($totals['sss'] ?? $totals['sss_ytd'] ?? 0);
            $philhealth = (float) ($totals['philhealth'] ?? $totals['philhealth_ytd'] ?? 0);
            $pagibig = (float) ($totals['pagibig'] ?? $totals['pagibig_ytd'] ?? 0);

            // Est. 13th Month Accrual = YTD basic salary earned / 12 (or paid 13th month if greater)
            $basicPay = (float) ($totals['basicPay'] ?? 0);
            $thirteenthMonthPaid = (float) ($totals['thirteenthMonth'] ?? 0);
            $thirteenthMonthAccrued = $thirteenthMonthPaid > 0 ? $thirteenthMonthPaid : round($basicPay / 12, 2);

            return [
                'year'                     => $currentYear,
                'gross_earnings'           => $gross,
                'taxable_income'           => $taxable,
                'non_taxable_earnings'     => $nonTaxable,
                'total_tax_withheld'       => $taxWithheld,
                'sss_ytd'                  => $sss,
                'philhealth_ytd'           => $philhealth,
                'pagibig_ytd'              => $pagibig,
                'thirteenth_month_accrued' => $thirteenthMonthAccrued,
            ];
        } catch (Exception $e) {
            // Fallback estimation
            $job = DB::table('accountjob')->where('idacct', $idacct)->first();
            $monthlySalary = $job && isset($job->salary) ? (float) $job->salary : 25000.00;
            $monthCount = max(1, (int) date('n'));
            $gross = round($monthlySalary * $monthCount, 2);

            return [
                'year'                     => $currentYear,
                'gross_earnings'           => $gross,
                'taxable_income'           => round($gross * 0.85, 2),
                'non_taxable_earnings'     => round($gross * 0.15, 2),
                'total_tax_withheld'       => round($gross * 0.05, 2),
                'sss_ytd'                  => round(1125.00 * $monthCount, 2),
                'philhealth_ytd'           => round(625.00 * $monthCount, 2),
                'pagibig_ytd'              => round(200.00 * $monthCount, 2),
                'thirteenth_month_accrued' => round($gross / 12, 2),
            ];
        }
    }

    /**
     * Build 7-14 Day Schedule Preview Strip
     */
    protected static function buildSchedulePreview(int $idacct, string $today): array
    {
        $shiftSchedule = HandleShiftSchedule::shiftSchedule($idacct);
        $preview = [];

        // 7-day weekly window: Monday to Sunday of the current week (7 consecutive days)
        $startDay = (int) date('N', strtotime($today)); // 1 (Mon) to 7 (Sun)
        $mondayOffset = 1 - $startDay;
        $startDate = date('Y-m-d', strtotime("$today $mondayOffset days"));
        $endDate   = date('Y-m-d', strtotime("$startDate +6 days"));

        // Query holidays in the preview window
        $holidays = Holiday::where('date', '>=', $startDate)
            ->where('date', '<=', $endDate . ' 23:59:59')
            ->select('date', 'name')
            ->get();

        $holidayMap = [];
        foreach ($holidays as $h) {
            $hDate = date('Y-m-d', strtotime($h->date));
            $holidayMap[$hDate] = $h->name ?: 'Holiday';
        }

        // Query approved leaves in the window with leave alias & type
        $leaves = AppLeave::where('app_leave.idacct', $idacct)
            ->whereBetween('app_leave.date', [$startDate, $endDate])
            ->where('app_leave.status', 1)
            ->leftJoin('leaves', 'app_leave.idleave', '=', 'leaves.id')
            ->select('app_leave.*', 'leaves.alias as leave_alias', 'leaves.type as leave_type_name')
            ->get()
            ->keyBy('date');

        // Query actual timesheet records in the window to detect absences
        $timesheetLogs = Timesheet::where('idacct', $idacct)
            ->whereBetween('date', [$startDate, $endDate])
            ->get()
            ->keyBy('date');

        $resolveLeaveCode = function ($leave) {
            if (!$leave) return null;
            if (!empty($leave->leave_alias)) {
                return strtoupper(trim($leave->leave_alias));
            }
            $typeName = strtolower($leave->leave_type_name ?? '');
            if (str_contains($typeName, 'sick')) return 'SL';
            if (str_contains($typeName, 'vacation')) return 'VL';
            if (str_contains($typeName, 'emergency')) return 'EL';
            if (str_contains($typeName, 'bereavement')) return 'BL';
            if (str_contains($typeName, 'maternity')) return 'ML';
            if (str_contains($typeName, 'paternity')) return 'PL';
            if (str_contains($typeName, 'solo')) return 'SPL';
            return 'LEAVE';
        };

        for ($i = 0; $i < 7; $i++) {
            $currentDate = date('Y-m-d', strtotime("$startDate +$i days"));
            $dayName = date('D', strtotime($currentDate));
            $fullDayName = date('l', strtotime($currentDate));
            $dayNumber = date('j', strtotime($currentDate));

            $shift = $shiftSchedule[$fullDayName] ?? null;
            $isRestday = isset($shift['type']) && $shift['type'] === 'Restday';

            // Check holiday on that day
            $isHoliday = isset($holidayMap[$currentDate]);
            $holidayName = $isHoliday ? $holidayMap[$currentDate] : null;

            // Check approved leave on that day
            $leave = $leaves->get($currentDate);
            $leaveCode = $resolveLeaveCode($leave);
            $leaveName = $leave ? ($leave->leave_type_name ?: 'Approved Leave') : null;

            // Check actual attendance log
            $timeLog = $timesheetLogs->get($currentDate);
            $hasTimeIn = $timeLog && !empty($timeLog->timein);

            $isAbsent = false;
            $statusCode = 'WORK';
            $displayText = 'Work';

            if ($isRestday) {
                $statusCode = 'REST';
                $displayText = 'Rest';
            } elseif ($isHoliday) {
                $statusCode = 'HOLIDAY';
                $displayText = 'Holiday';
            } elseif ($leaveCode) {
                $statusCode = 'LEAVE';
                $displayText = $leaveCode;
            } elseif ($currentDate < $today) {
                if ($hasTimeIn) {
                    $statusCode = 'WORK';
                    $displayText = 'Work';
                } else {
                    $isAbsent = true;
                    $statusCode = 'ABSENT';
                    $displayText = 'Absent';
                }
            } elseif ($currentDate === $today) {
                $statusCode = 'TODAY';
                $displayText = 'Today';
            } else {
                $statusCode = 'WORK';
                $displayText = 'Work';
            }

            $shiftName = $isRestday ? 'Rest Day' : ($shift['desc'] ?? 'Regular Shift');
            $shiftTime = $isRestday ? 'Rest Day' : '8:00 AM - 5:00 PM';
            if (!empty($shift['stime']) && !empty($shift['ftime'])) {
                $shiftTime = date('g:i A', strtotime($shift['stime'])) . ' - ' . date('g:i A', strtotime($shift['ftime']));
            }

            $preview[] = [
                'date'         => $currentDate,
                'day_name'     => $dayName,
                'day_number'   => $dayNumber,
                'shift_name'   => $shiftName,
                'shift_time'   => $shiftTime,
                'is_today'     => ($currentDate === $today),
                'is_restday'   => $isRestday,
                'is_holiday'   => $isHoliday,
                'is_absent'    => $isAbsent,
                'holiday_name' => $holidayName,
                'leave_name'   => $leaveName,
                'leave_code'   => $leaveCode,
                'status_code'  => $statusCode,
                'display_text' => $displayText,
            ];
        }

        return $preview;
    }

    /**
     * Build Upcoming Philippine Public Holidays Spotlight (This Month & Upcoming)
     */
    protected static function buildUpcomingHolidays(string $today): array
    {
        // Fetch upcoming holidays starting from today onwards
        $holidays = Holiday::select('id', 'name', 'date', 'idtype')
            ->where('date', '>=', $today)
            ->orderBy('date', 'asc')
            ->limit(10)
            ->get();

        // If no future holidays found in current year, fetch the next upcoming holidays
        if ($holidays->isEmpty()) {
            $holidays = Holiday::select('id', 'name', 'date', 'idtype')
                ->orderBy('date', 'asc')
                ->limit(5)
                ->get();
        }

        $list = [];
        foreach ($holidays as $h) {
            $timestamp = strtotime($h->date);
            $cleanDate = date('Y-m-d', $timestamp);
            $formattedDate = date('M d, Y', $timestamp);
            $daysAway = (int) round((strtotime($cleanDate) - strtotime($today)) / (60 * 60 * 24));
            $type = ($h->idtype == 1) ? 'Regular Holiday' : 'Special Non-Working Holiday';
            $isSpecial = ($h->idtype != 1);

            $list[] = [
                'id'             => (int) $h->id,
                'name'           => (string) $h->name,
                'title'          => (string) $h->name,
                'date'           => $cleanDate,
                'formatted_date' => $formattedDate,
                'month'          => date('M', $timestamp),
                'day'            => date('d', $timestamp),
                'type'           => $type,
                'is_special'     => $isSpecial,
                'days_away'      => $daysAway,
                'days_remaining' => $daysAway,
            ];
        }

        return $list;
    }

    /**
     * Build Company Announcements Feed with Employee Read State
     */
    protected static function buildAnnouncements($user): array
    {
        try {
            $announcements = GetAnnouncementsQuery::execute(['user' => $user]);
            return is_array($announcements) ? $announcements : $announcements->toArray();
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Build Carousel Banners for Mobile & Web
     */
    protected static function buildBanners($user, string $today): array
    {
        $banners = [];

        // 1. Featured Next Holiday Banner
        $upcomingHolidays = self::buildUpcomingHolidays($today);
        if (!empty($upcomingHolidays)) {
            $nextHol = $upcomingHolidays[0];
            $daysAway = (int) ($nextHol['days_away'] ?? 0);
            $daysText = $daysAway === 0
                ? 'Today'
                : ($daysAway > 0 ? "In {$daysAway} " . ($daysAway === 1 ? 'day' : 'days') : "In {$daysAway} days");
            $badge = $daysAway === 0 ? "TODAY'S HOLIDAY" : ($daysAway === 1 ? "TOMORROW'S HOLIDAY" : "NEXT HOLIDAY");

            $banners[] = [
                'type'      => 'HOLIDAY',
                'title'     => (string) $nextHol['name'],
                'date'      => "{$nextHol['formatted_date']} • {$daysText}",
                'badge'     => $badge,
                'days_away' => $daysAway,
                'image'     => '',
            ];
        }

        // 2. Company Events & Announcements
        $announcements = self::buildAnnouncements($user);
        if (!empty($announcements)) {
            foreach (array_slice($announcements, 0, 2) as $ann) {
                $category = strtoupper($ann['category'] ?? 'COMPANY EVENT');
                $banners[] = [
                    'type'  => $category,
                    'title' => (string) ($ann['title'] ?? 'Company Event'),
                    'date'  => (string) ($ann['date'] ?? date('M d, Y')),
                    'badge' => $category,
                    'image' => (string) ($ann['image'] ?? 'https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=800&q=80'),
                ];
            }
        }

        if (count($banners) < 2) {
            $banners[] = [
                'type'  => 'PAYROLL',
                'title' => 'Upcoming Payroll Cutoff & Disbursal Notice',
                'date'  => 'Target Release: ' . date('M d, Y', strtotime('+5 days')),
                'badge' => 'PAYROLL NOTICE',
                'image' => '',
            ];
            $banners[] = [
                'type'  => 'COMPANY EVENT',
                'title' => 'Annual Performance & Compliance Review',
                'date'  => date('M d, Y', strtotime('+14 days')),
                'badge' => 'COMPANY NOTICE',
                'image' => '',
            ];
        }

        return $banners;
    }

    /**
     * Build Recent Activity Feed
     */
    protected static function buildRecentActivities(int $idacct, $user): array
    {
        $activities = [];
        $recentApps = self::buildRecentApplications($idacct, $user);

        foreach (array_slice($recentApps, 0, 5) as $app) {
            $statusStr = $app['status'] == 1 ? 'Approved' : ($app['status'] == 2 ? 'Declined' : 'Submitted');
            $activities[] = [
                'id'          => 'app_' . $app['id'],
                'title'       => $app['str_type'] . ' ' . $statusStr,
                'description' => $app['docnumber'] . ($app['remarks'] ? ' - ' . $app['remarks'] : ''),
                'time'        => $app['date_applied'] ?: 'Recently',
                'type'        => $app['status'] == 1 ? 'approved' : ($app['status'] == 2 ? 'declined' : 'submitted'),
                'app_type'    => $app['type'],
                'icon'        => $app['type'] === 'leave' ? 'Calendar' : ($app['type'] === 'ot' ? 'Clock' : 'FileText'),
                'raw_time'    => $app['date'] ?? date('Y-m-d'),
            ];
        }

        return $activities;
    }
}
