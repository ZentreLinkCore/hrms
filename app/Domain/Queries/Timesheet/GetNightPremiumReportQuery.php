<?php

namespace App\Domain\Queries\Timesheet;

use App\Domain\Queries\Query;

class GetNightPremiumReportQuery extends Query
{
    /**
     * Night premium (NP) and night premium overtime (NPOT) breakdown columns.
     * An employee qualifies for the report if any of these is greater than 0.
     */
    private const NP_FIELDS = [
        'np_npreg', 'np_rd', 'np_sh', 'np_shrd', 'np_lh', 'np_lhrd', 'np_lsh', 'np_lshrd',
        'npot_npot', 'npot_rd', 'npot_sh', 'npot_shrd', 'npot_lh', 'npot_lhrd', 'npot_lsh', 'npot_lshrd',
    ];

    public static function execute($params = [])
    {
        $result = BuildTimesheetReportRowsQuery::build($params);

        if (empty($result['period'])) {
            return ['period' => null, 'employees' => [], 'count' => 0];
        }

        // Night premium report: employees with any NP or NPOT hours in the period.
        $employees = array_values(array_filter(
            $result['employees'],
            function ($emp) {
                foreach (self::NP_FIELDS as $field) {
                    if (($emp[$field] ?? 0) > 0) {
                        return true;
                    }
                }
                return false;
            }
        ));

        return [
            'period'    => $result['period'],
            'employees' => $employees,
            'count'     => count($employees),
        ];
    }
}
