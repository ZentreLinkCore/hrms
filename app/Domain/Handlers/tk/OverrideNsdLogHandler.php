<?php

namespace App\Domain\Handlers\tk;

use App\Domain\Handlers\Handler;
use App\Models\NsdLog;
use App\Models\Timesheet;
use Illuminate\Support\Facades\DB;

class OverrideNsdLogHandler extends Handler
{
    public static function execute($params = [])
    {
        $id = $params['id'];
        $overrideHours = $params['overrideHours'];
        $remarks = $params['remarks'] ?? null;

        $timesheetId = (int)str_replace('NSD-', '', $id);

        return DB::transaction(function () use ($timesheetId, $overrideHours, $remarks) {
            $timesheet = Timesheet::findOrFail($timesheetId);

            $log = NsdLog::updateOrCreate([
                'timesheet_id' => $timesheetId
            ], [
                'override_hours' => (float)$overrideHours,
                'status' => 'overridden',
                'remarks' => $remarks
            ]);

            // Format mapped output
            $logDetails = Timesheet::leftJoin('vw_accounts_details', 'timesheet.idacct', '=', 'vw_accounts_details.id')
                ->leftJoin('nsd_logs', 'timesheet.id', '=', 'nsd_logs.timesheet_id')
                ->leftJoin('shift', 'timesheet.idshift', '=', 'shift.id')
                ->select(
                    'timesheet.id as timesheet_id',
                    'timesheet.date_in',
                    'timesheet.timein',
                    'timesheet.date_out',
                    'timesheet.timeout',
                    'timesheet.np as calculated_hours',
                    'shift.type as shift_schedule_desc',
                    'vw_accounts_details.fullname as employee_name',
                    'vw_accounts_details.empid as employee_code',
                    'vw_accounts_details.unit as department_name',
                    'nsd_logs.override_hours',
                    'nsd_logs.status',
                    'nsd_logs.remarks'
                )
                ->where('timesheet.id', $timesheetId)
                ->first();

            $punchInStr = '';
            if ($logDetails->date_in) {
                $datePart = is_string($logDetails->date_in) ? substr($logDetails->date_in, 0, 10) : $logDetails->date_in->format('Y-m-d');
                $timePart = $logDetails->timein ? substr($logDetails->timein, 0, 5) : '00:00';
                $punchInStr = $datePart . ' ' . $timePart;
            }

            $punchOutStr = '';
            if ($logDetails->date_out) {
                $datePart = is_string($logDetails->date_out) ? substr($logDetails->date_out, 0, 10) : $logDetails->date_out->format('Y-m-d');
                $timePart = $logDetails->timeout ? substr($logDetails->timeout, 0, 5) : '00:00';
                $punchOutStr = $datePart . ' ' . $timePart;
            }

            return [
                'success' => true,
                'data' => [
                    'id' => 'NSD-' . str_pad($logDetails->timesheet_id, 3, '0', STR_PAD_LEFT),
                    'db_id' => $logDetails->timesheet_id,
                    'employeeId' => $logDetails->employee_code ?? 'EMP-' . $logDetails->idacct,
                    'employeeName' => $logDetails->employee_name ?? 'Unknown',
                    'department' => $logDetails->department_name ?? 'Operations',
                    'schedule' => $logDetails->shift_schedule_desc ?? '22:00 – 06:00',
                    'punchIn' => $punchInStr,
                    'punchOut' => $punchOutStr,
                    'calculatedHours' => (float)$logDetails->calculated_hours,
                    'overrideHours' => $logDetails->override_hours !== null ? (float)$logDetails->override_hours : null,
                    'status' => $logDetails->status ?? 'pending',
                    'remarks' => $logDetails->remarks,
                ]
            ];
        });
    }
}
