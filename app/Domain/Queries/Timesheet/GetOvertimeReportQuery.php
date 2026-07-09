<?php

namespace App\Domain\Queries\Timesheet;

use App\Domain\Queries\Query;

class GetOvertimeReportQuery extends Query
{
    public static function execute($params = [])
    {
        $result = BuildTimesheetReportRowsQuery::build($params);

        if (empty($result['period'])) {
            return ['period' => null, 'employees' => [], 'count' => 0];
        }

        // Overtime report: employees with overtime hours in the period.
        $employees = array_values(array_filter(
            $result['employees'],
            fn($emp) => ($emp['ot_hrs'] ?? 0) > 0
        ));

        return [
            'period'    => $result['period'],
            'employees' => $employees,
            'count'     => count($employees),
        ];
    }
}
