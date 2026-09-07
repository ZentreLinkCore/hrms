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
                    $start = substr((string) $record['date'], 0, 10);
                    $end = substr((string) $record['date'], 0, 10);

                    $extendedProps = [
                        'isApplication' => false,
                        'type' => 'timesheet',
                    ];
                } else {
                    $status = (int) (is_array($record) ? ($record['status'] ?? 0) : ($record->status ?? 0));
                    $icon = match ($status) {
                        1 => 'text-success',
                        2 => 'text-danger',
                        default => 'text-warning',
                    };

                    if ($type == 'ot') {
                        $rawStart = is_array($record) ? ($record['date_from'] ?? $record['date'] ?? '') : ($record->date_from ?? $record->date ?? '');
                        $rawEnd = is_array($record) ? ($record['date_to'] ?? $record['date'] ?? $rawStart) : ($record->date_to ?? $record->date ?? $rawStart);
                    } else {
                        $rawStart = $rawEnd = is_array($record) ? ($record['date'] ?? '') : ($record->date ?? '');
                    }
                    $start = substr((string) $rawStart, 0, 10);
                    $end = substr((string) ($rawEnd ?: $rawStart), 0, 10);

                    $extendedProps = [
                        'id' => is_array($record) ? ($record['id'] ?? null) : ($record->id ?? null),
                        'docnumber' => is_array($record) ? ($record['docnumber'] ?? null) : ($record->docnumber ?? null),
                        'remarks' => is_array($record) ? ($record['remarks'] ?? null) : ($record->remarks ?? null),
                        'isApplication' => true,
                        'status' => $status,
                        'type' => $type,
                        'icon' => '<span class="icon-xs mdi mdi-circle ' . $icon . ' me-1"></span>',
                    ];

                    $recType = is_array($record) ? ($record['type'] ?? null) : ($record->type ?? null);
                    if ($type == 'cs' && !empty($recType)) {
                        $extendedProps['newshift'] = $recType;
                    }

                    if ($type == 'leave' && !empty($recType)) {
                        $title = $recType;
                        $backgroundColor = is_array($record) ? ($record['color'] ?? $backgroundColor) : ($record->color ?? $backgroundColor);
                    }
                }

                return [
                    'title' => $title,
                    'start' => $start,
                    'end' => $end,
                    'type' => $type,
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
