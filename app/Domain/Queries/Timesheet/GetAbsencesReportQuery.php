<?php

namespace App\Domain\Queries\Timesheet;

use App\Domain\Queries\Query;

class GetAbsencesReportQuery extends Query
{
    public static function execute($params = [])
    {
        $result = BuildTimesheetReportRowsQuery::build($params);

        if (empty($result['period'])) {
            return ['period' => null, 'employees' => [], 'count' => 0];
        }

        // Absences report: employees with absences or approved leaves in the period.
        // The per-leave-type breakdown is already computed live on each row.
        $employees = array_values(array_filter(
            $result['employees'],
            fn($emp) => ($emp['absents'] ?? 0) > 0 || ($emp['leaves'] ?? 0) > 0
        ));

        return [
            'period'    => $result['period'],
            'employees' => $employees,
            'count'     => count($employees),
        ];
    }
}
