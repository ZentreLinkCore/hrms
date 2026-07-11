<?php

namespace App\Domain\Queries\Timesheet;

use App\Domain\Queries\Query;
use App\Models\AppOvertime;
use App\Models\AppChangeShift;
use App\Models\AppLeave;
use App\Models\AppAdjustment;
use App\Models\AppOfficialBusinessTrip;
use App\Domain\Queries\PayPeriod\HandlePayPeriodQuery;

class GetTimesheetExceptionsQuery extends Query
{
    public static function execute($params = [])
    {
        // Accept the legacy period_key (start_end) by mapping it to from/to so the
        // shared period resolver can handle it alongside prev/next/period navigation.
        if (empty($params['from']) && empty($params['to'])
            && !empty($params['period_key']) && str_contains($params['period_key'], '_')) {
            [$params['from'], $params['to']] = explode('_', $params['period_key']);
        }

        // Resolve the cutoff the same way the processing roster does.
        $cutoff = HandlePayPeriodQuery::handlePeriod($params);

        if (!is_array($cutoff) || empty($cutoff['id'])) {
            return [];
        }

        $periodId = $cutoff['id'];
        $exceptions = [];

        // 1. Pending Overtimes
        $overtimes = AppOvertime::where('app_overtime.idpayperiod', $periodId)
            ->where('app_overtime.status', 0)
            ->join('vw_accounts_details', 'app_overtime.idacct', '=', 'vw_accounts_details.id')
            ->select(
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.position',
                'vw_accounts_details.unit',
                'app_overtime.planhrs',
                'app_overtime.date'
            )
            ->get();

        foreach ($overtimes as $ot) {
            $exceptions[] = [
                'empid' => $ot->empid,
                'fullname' => $ot->fullname,
                'position' => $ot->position ?? 'N/A',
                'unit' => $ot->unit ?? 'General',
                'issue_type' => 'Overtime',
                'description' => "Pending Overtime request of " . floatval($ot->planhrs) . " hours on " . date('Y-m-d', strtotime($ot->date)) . ".",
                'resolve_link' => '/timekeeping/overtime'
            ];
        }

        // 2. Pending Shifts (Change Shifts)
        $shifts = AppChangeShift::where('app_shift.idpayperiod', $periodId)
            ->where('app_shift.status', 0)
            ->join('vw_accounts_details', 'app_shift.idacct', '=', 'vw_accounts_details.id')
            ->select(
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.position',
                'vw_accounts_details.unit',
                'app_shift.date',
                'app_shift.created_at'
            )
            ->get();

        foreach ($shifts as $shift) {
            $exceptions[] = [
                'empid' => $shift->empid,
                'fullname' => $shift->fullname,
                'position' => $shift->position ?? 'N/A',
                'unit' => $shift->unit ?? 'General',
                'issue_type' => 'Shift',
                'description' => "Unapproved Change Shift request pending approval since " . date('Y-m-d', strtotime($shift->created_at)) . ".",
                'resolve_link' => '/timekeeping/daily-monitoring'
            ];
        }

        // 3. Pending Leaves
        $leaves = AppLeave::where('app_leave.idpayperiod', $periodId)
            ->where('app_leave.status', 0)
            ->join('vw_accounts_details', 'app_leave.idacct', '=', 'vw_accounts_details.id')
            ->select(
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.position',
                'vw_accounts_details.unit',
                'app_leave.days',
                'app_leave.date'
            )
            ->get();

        foreach ($leaves as $leave) {
            $exceptions[] = [
                'empid' => $leave->empid,
                'fullname' => $leave->fullname,
                'position' => $leave->position ?? 'N/A',
                'unit' => $leave->unit ?? 'General',
                'issue_type' => 'Leave',
                'description' => "Leave application for " . floatval($leave->days) . " day has not been approved by supervisor.",
                'resolve_link' => '/timekeeping/leaves'
            ];
        }

        // 4. Pending Attendance Adjustments
        $adjustments = AppAdjustment::where('app_adjustment.idpayperiod', $periodId)
            ->where('app_adjustment.status', 0)
            ->join('vw_accounts_details', 'app_adjustment.idacct', '=', 'vw_accounts_details.id')
            ->select(
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.position',
                'vw_accounts_details.unit',
                'app_adjustment.date'
            )
            ->get();

        foreach ($adjustments as $adj) {
            $exceptions[] = [
                'empid' => $adj->empid,
                'fullname' => $adj->fullname,
                'position' => $adj->position ?? 'N/A',
                'unit' => $adj->unit ?? 'General',
                'issue_type' => 'Adjustment',
                'description' => "Pending Attendance Adjustment request on " . date('Y-m-d', strtotime($adj->date)) . ".",
                'resolve_link' => '/timekeeping/attendance-adjustment'
            ];
        }

        // 5. Pending OBTs (Official Business Trips)
        $obts = AppOfficialBusinessTrip::where('app_obt.idpayperiod', $periodId)
            ->where('app_obt.status', 0)
            ->join('vw_accounts_details', 'app_obt.idacct', '=', 'vw_accounts_details.id')
            ->select(
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.position',
                'vw_accounts_details.unit',
                'app_obt.date'
            )
            ->get();

        foreach ($obts as $obt) {
            $exceptions[] = [
                'empid' => $obt->empid,
                'fullname' => $obt->fullname,
                'position' => $obt->position ?? 'N/A',
                'unit' => $obt->unit ?? 'General',
                'issue_type' => 'OBT',
                'description' => "Pending Official Business Trip request on " . date('Y-m-d', strtotime($obt->date)) . ".",
                'resolve_link' => '/timekeeping/obt'
            ];
        }

        return $exceptions;
    }
}
