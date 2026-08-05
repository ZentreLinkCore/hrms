<?php

namespace App\Queries\Nsd;

use App\Queries\Query;
use App\Models\Timesheet;

class GetNsdLogsQuery extends Query
{
    public static function execute($params = [])
    {
        $query = Timesheet::leftJoin('vw_accounts_details', 'timesheet.idacct', '=', 'vw_accounts_details.id')
            ->leftJoin('nsd_logs', 'timesheet.id', '=', 'nsd_logs.timesheet_id')
            ->leftJoin('shift', 'timesheet.idshift', '=', 'shift.id')
            ->select(
                'timesheet.id as timesheet_id',
                'timesheet.date as timesheet_date',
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
            ->where(function ($q) {
                $q->where('shift.is_night_shift', 1)
                  ->orWhere('timesheet.np', '>', 0);
            });

        if (!empty($params['search'])) {
            $search = strtolower(trim($params['search']));
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(vw_accounts_details.fullname) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(vw_accounts_details.empid) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(vw_accounts_details.unit) LIKE ?', ["%{$search}%"]);
            });
        }

        if (!empty($params['department']) && $params['department'] !== 'All') {
            $query->where('vw_accounts_details.unit', $params['department']);
        }

        if (!empty($params['status']) && $params['status'] !== 'All') {
            $status = strtolower($params['status']);
            if ($status === 'pending') {
                $query->where(function ($q) {
                    $q->whereNull('nsd_logs.status')
                      ->orWhere('nsd_logs.status', 'pending');
                });
            } else {
                $query->where('nsd_logs.status', $status);
            }
        }

        $perPage = isset($params['per_page']) ? (int)$params['per_page'] : 10;
        $page = isset($params['page']) ? (int)$params['page'] : 1;

        $paginated = $query->orderBy('timesheet.id', 'desc')->paginate($perPage, ['*'], 'page', $page);

        $items = collect($paginated->items())->map(function ($log) {
            $status = $log->status ?? 'pending';

            $punchInStr = '';
            if ($log->date_in) {
                $datePart = is_string($log->date_in) ? substr($log->date_in, 0, 10) : $log->date_in->format('Y-m-d');
                $timePart = $log->timein ? substr($log->timein, 0, 5) : '00:00';
                $punchInStr = $datePart . ' ' . $timePart;
            }

            $punchOutStr = '';
            if ($log->date_out) {
                $datePart = is_string($log->date_out) ? substr($log->date_out, 0, 10) : $log->date_out->format('Y-m-d');
                $timePart = $log->timeout ? substr($log->timeout, 0, 5) : '00:00';
                $punchOutStr = $datePart . ' ' . $timePart;
            }

            return [
                'id' => 'NSD-' . str_pad($log->timesheet_id, 3, '0', STR_PAD_LEFT),
                'db_id' => $log->timesheet_id,
                'employeeId' => $log->employee_code ?? 'EMP-' . $log->timesheet_id,
                'employeeName' => $log->employee_name ?? 'Unknown',
                'department' => $log->department_name ?? 'Operations',
                'schedule' => $log->shift_schedule_desc ?? '22:00 – 06:00',
                'punchIn' => $punchInStr,
                'punchOut' => $punchOutStr,
                'calculatedHours' => (float)$log->calculated_hours,
                'overrideHours' => $log->override_hours !== null ? (float)$log->override_hours : null,
                'status' => $status,
                'remarks' => $log->remarks,
            ];
        })->toArray();

        return [
            'data' => $items,
            'total' => $paginated->total(),
            'current_page' => $paginated->currentPage(),
            'last_page' => $paginated->lastPage(),
            'per_page' => $paginated->perPage(),
        ];
    }
}
