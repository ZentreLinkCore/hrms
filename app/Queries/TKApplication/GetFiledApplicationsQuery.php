<?php

namespace App\Queries\TKApplication;

use App\Queries\Query;
use App\Models\AppAdjustment;
use App\Models\AppOvertime;
use App\Models\AppOfficialBusinessTrip;
use App\Queries\ChangeShift\HandleChangeShiftQuery;
use App\Queries\Leave\HandleLeavesQuery;
use App\Handlers\Timesheet\HandleTimesheetLogs;

class GetFiledApplicationsQuery extends Query
{
    // Unified calendar-event feed across all 5 filing types + timesheet, for the dashboard calendar.
    public static function forCalendar($idacct): array
    {
        $applications = [];

        $processRecords = function ($records, $title, $backgroundColor, $type) {
            $records = collect($records);
            return $records->map(function ($record) use ($title, $backgroundColor, $type) {
                if ($type == 'timesheet') {
                    $title = $record['title'];
                    $start = $record['date'];
                    $end = $record['date'];

                    $extendedProps = [];
                } else {
                    $icon = match ($record->status) {
                        1 => 'text-success',
                        2 => 'text-danger',
                        0 => 'text-warning',
                    };

                    if ($type == 'ot') {
                        $start = $record->date_from;
                        $end = $record->date_to;
                    } else {
                        $start = $end = $record->date;
                    }

                    $extendedProps = [
                        'id' => $record->id,
                        'docnumber' => $record->docnumber,
                        'remarks' => $record->remarks,
                        'isApplication' => true,
                        'status' => $record->status,
                        'type' => $type,
                        'icon' => '<span class="icon-xs mdi mdi-circle ' . $icon . ' me-1"></span>',
                    ];

                    if ($type == 'cs' && isset($record->type) && $record->type) {
                        $extendedProps['newshift'] = $record->type;
                    }

                    if ($type == 'leave' && isset($record->type) && $record->type) {
                        $title = $record['type'];
                        $backgroundColor = $record['color'];
                    }
                }

                return [
                    'title' => $title,
                    'start' => $start,
                    'end' => $end,
                    'backgroundColor' => $backgroundColor,
                    'extendedProps' => $extendedProps,
                ];
            })->toArray();
        };

        $changeShift = HandleChangeShiftQuery::app_shift($idacct);
        if (isset($changeShift) && $changeShift) {
            $applications = array_merge(
                $applications,
                $processRecords($changeShift, 'Change Shift', '#40e0d0', 'cs')
            );
        }

        $adjustment = AppAdjustment::where('idacct', $idacct)->get();
        if (isset($adjustment) && $adjustment) {
            $applications = array_merge(
                $applications,
                $processRecords($adjustment, 'Attendance Adjustment', '#8a2be2', 'aa')
            );
        }

        $overtime = AppOvertime::where('idacct', $idacct)->get();
        if (isset($overtime) && $overtime) {
            $applications = array_merge(
                $applications,
                $processRecords($overtime, 'Overtime', '#8d6e63', 'ot')
            );
        }

        $obtrip = AppOfficialBusinessTrip::where('idacct', $idacct)->get();
        if (isset($obtrip) && $obtrip) {
            $applications = array_merge(
                $applications,
                $processRecords($obtrip, 'Official Business Trip', '#00bbf0', 'obt')
            );
        }

        $leaves = HandleLeavesQuery::app_leave($idacct);
        if (isset($leaves) && $leaves) {
            $applications = array_merge(
                $applications,
                $processRecords($leaves, 'Leaves', '#ffffff', 'leave')
            );
        }

        $timesheet = HandleTimesheetLogs::getTimeLogs($idacct);
        if (isset($timesheet) && $timesheet) {
            $timesheet = collect($timesheet);
            $applications = array_merge(
                $applications,
                $processRecords($timesheet, 'Timesheet', '#25a848db', 'timesheet')
            );
        }

        return $applications;
    }
}
