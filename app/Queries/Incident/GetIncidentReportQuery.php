<?php

namespace App\Queries\Incident;

use App\Queries\Query;
use App\Models\IncidentReport;
use App\Models\Unit;
use App\Handlers\HandleGlobal;

class GetIncidentReportQuery extends Query
{
    public static function execute($params = [])
    {
        $query = IncidentReport::query()
            ->leftJoin('vw_accounts_details as subj', 'subj.id', '=', 'incident_reports.idacct')
            ->leftJoin('vw_accounts_details as asgn', 'asgn.id', '=', 'incident_reports.idacct_assignee')
            ->select(
                'incident_reports.*',
                'subj.empid as subject_empid',
                'subj.fullname as subject_fullname',
                'subj.unit as subject_unit',
                'subj.position as subject_position',
                'asgn.fullname as assignee_fullname'
            )
            ->with(['parties', 'actions']);

        // 1. Filter by Status
        if (!empty($params['status']) && $params['status'] !== 'all') {
            $query->where('incident_reports.status', strtolower($params['status']));
        }

        // 2. Filter by Severity
        if (!empty($params['severity']) && $params['severity'] !== 'all') {
            $query->where('incident_reports.severity', strtolower($params['severity']));
        }

        // 3. Filter by Category
        if (!empty($params['category']) && $params['category'] !== 'all') {
            $query->where('incident_reports.category', $params['category']);
        }

        // 4. Filter by Department
        if (!empty($params['department']) && $params['department'] !== 'all') {
            $dept = $params['department'];
            $query->where(function ($q) use ($dept) {
                $q->where('subj.unit', $dept)
                  ->orWhere('incident_reports.department', $dept);
            });
        }

        // 5. Filter by Date range
        if (!empty($params['date_from'])) {
            $query->whereDate('incident_reports.occurred_at', '>=', $params['date_from']);
        }
        if (!empty($params['date_to'])) {
            $query->whereDate('incident_reports.occurred_at', '<=', $params['date_to']);
        }

        // 6. Search Query (AC-10)
        if (!empty($params['search'])) {
            $search = $params['search'];
            $query->where(function ($q) use ($search) {
                $q->where('incident_reports.title', 'like', "%{$search}%")
                  ->orWhere('incident_reports.ir_number', 'like', "%{$search}%")
                  ->orWhere('incident_reports.reported_by', 'like', "%{$search}%")
                  ->orWhere('incident_reports.category', 'like', "%{$search}%")
                  ->orWhere('incident_reports.department', 'like', "%{$search}%")
                  ->orWhere('subj.empid', 'like', "%{$search}%")
                  ->orWhere('subj.fullname', 'like', "%{$search}%")
                  ->orWhere('asgn.fullname', 'like', "%{$search}%");
            });
        }

        // Order by reported_at desc, then id desc
        $query->orderBy('incident_reports.reported_at', 'desc')
              ->orderBy('incident_reports.id', 'desc');

        $entries = $params['entries'] ?? 10;
        $paginator = ($entries === 'all')
            ? $query->get()
            : $query->paginate((int) $entries);

        return [
            'incidents' => $paginator,
            'filter'    => self::filters(),
        ];
    }

    /**
     * Filter options payload matching Spec Section 4b, 5b and AC-6
     */
    public static function filters(): array
    {
        $categories = [
            ['id' => 'Workplace Safety', 'text' => 'Workplace Safety'],
            ['id' => 'Security',         'text' => 'Security'],
            ['id' => 'HR Conduct',       'text' => 'HR Conduct'],
            ['id' => 'Environmental',    'text' => 'Environmental'],
            ['id' => 'Data Privacy',     'text' => 'Data Privacy'],
            ['id' => 'Facilities',       'text' => 'Facilities'],
        ];

        $severities = [
            ['id' => 'low',      'text' => 'Low (Minor)'],
            ['id' => 'medium',   'text' => 'Medium (Moderate)'],
            ['id' => 'high',     'text' => 'High (Major)'],
            ['id' => 'critical', 'text' => 'Critical (Severe)'],
        ];

        $statuses = [
            ['id' => 'all',           'text' => 'All Statuses'],
            ['id' => 'open',          'text' => 'Open'],
            ['id' => 'investigating', 'text' => 'Investigating'],
            ['id' => 'resolved',      'text' => 'Resolved'],
            ['id' => 'closed',        'text' => 'Closed'],
            ['id' => 'cancelled',     'text' => 'Cancelled'],
        ];

        $departments = Unit::where('id', '<>', 1)
            ->orderBy('name')
            ->get()
            ->map(function ($u) {
                return [
                    'id'   => $u->name,
                    'text' => $u->name,
                ];
            })
            ->values()
            ->all();

        $employees = HandleGlobal::getFilterEmployees();

        return [
            'categories'  => $categories,
            'severities'  => $severities,
            'statuses'    => $statuses,
            'departments' => $departments,
            'employees'   => $employees,
        ];
    }
}
