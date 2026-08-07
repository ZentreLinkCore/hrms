<?php

namespace App\Queries\Shared;

use App\Queries\Query;
use Illuminate\Support\Facades\DB;

/**
 * Shared org-lookup helpers consumed by multiple query classes.
 * Extracted from GetTimesheetAdjustmentsQuery::departmentOptions() so
 * every caller (CalendarSchedule, TimesheetAdjustments, …) shares one
 * source of truth instead of each owning a private copy.
 */
class OrgOptionsQuery extends Query
{
    /**
     * Returns all distinct department (unit) values from vw_accounts_details,
     * prefixed with an "All Departments" sentinel, in the same {value, label}
     * shape already used by timesheet_adjustment on the frontend.
     *
     * @return array<int, array{value: string, label: string}>
     */
    public static function departments(): array
    {
        return DB::table('vw_accounts_details')
            ->whereNotNull('unit')
            ->where('unit', '!=', '')
            ->distinct()
            ->orderBy('unit')
            ->pluck('unit')
            ->map(fn ($u) => ['value' => $u, 'label' => $u])
            ->prepend(['value' => 'all', 'label' => 'All Departments'])
            ->values()
            ->toArray();
    }
}
