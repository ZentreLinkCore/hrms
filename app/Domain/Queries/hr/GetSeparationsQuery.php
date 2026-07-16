<?php

namespace App\Domain\Queries\hr;

use App\Domain\Queries\Query;
use App\Models\Account;
use App\Models\Unit;
use App\Models\EmployeeSeparation;
use App\Domain\Handlers\HandleGlobal;
use Illuminate\Support\Facades\DB;

class GetSeparationsQuery extends Query
{
    /**
     * Paginated separations resolved to the frontend SeparationItem shape,
     * plus the filter option lists. Response matches the Gate-1 hard-coded
     * api/separation.api.ts → { separations: <paginator>, filter: {...} }.
     */
    public static function execute($params = [])
    {
        $query = EmployeeSeparation::query()
            ->join('vw_accounts_details as v', 'v.id', '=', 'employee_separation.idacct')
            ->select(
                'employee_separation.*',
                'v.empid',
                'v.fullname',
                'v.position',
                'v.unit as department'
            )
            ->with('clearance');

        // Filters
        if (!empty($params['type']) && $params['type'] !== 'All') {
            $query->where('employee_separation.separation_type', $params['type']);
        }

        if (!empty($params['status']) && $params['status'] !== 'All') {
            $query->where('employee_separation.status', $params['status']);
        }

        if (!empty($params['department']) && $params['department'] !== 'All') {
            $query->where('v.unit', $params['department']);
        }

        if (!empty($params['search'])) {
            $search = $params['search'];
            $query->where(function ($q) use ($search) {
                $q->where('v.fullname', 'like', "%{$search}%")
                  ->orWhere('v.empid', 'like', "%{$search}%")
                  ->orWhere('v.position', 'like', "%{$search}%");
            });
        }

        // Sort (by employee name); default newest filed first
        if (($params['sort'] ?? '') === 'ASC') {
            $query->orderBy('v.fullname', 'asc');
        } elseif (($params['sort'] ?? '') === 'DESC') {
            $query->orderBy('v.fullname', 'desc');
        } else {
            $query->orderBy('employee_separation.filed_date', 'desc')
                  ->orderBy('employee_separation.id', 'desc');
        }

        $entries = $params['entries'] ?? 10;
        $separations = $entries === 'all'
            ? $query->get()
            : $query->paginate((int) $entries);

        // Resolve approver + clearance signer ids -> display names in one lookup.
        $collection = $entries === 'all' ? $separations : $separations->getCollection();

        $ids = $collection->pluck('approved_by')
            ->merge($collection->flatMap(fn ($s) => $s->clearance->pluck('signed_by')))
            ->filter()
            ->unique()
            ->values();

        $names = $ids->isEmpty()
            ? collect()
            : Account::whereIn('id', $ids)
                ->select('id', DB::raw("CONCAT(fname, ' ', lname) as name"))
                ->pluck('name', 'id');

        $mapper = function ($sep) use ($names) {
            return [
                'id'               => $sep->id,
                'empid'            => $sep->empid,
                'fullname'         => $sep->fullname,
                'position'         => $sep->position,
                'department'       => $sep->department,
                'separation_type'  => $sep->separation_type,
                'reason'           => $sep->reason,
                'filed_date'       => $sep->filed_date,
                'last_working_day' => $sep->last_working_day,
                'effective_date'   => $sep->effective_date,
                'status'           => $sep->status,
                'approved_by'      => $sep->approved_by ? ($names[$sep->approved_by] ?? null) : null,
                'approved_date'    => $sep->approved_date,
                'remarks'          => $sep->remarks,
                'clearance'        => $sep->clearance->map(fn ($c) => [
                    'id'             => $c->id,
                    'area'           => $c->area,
                    'status'         => $c->status,
                    'accountability' => $c->accountability,
                    'amount'         => (float) $c->amount,
                    'cleared_by'     => $c->cleared_by,                                    // departmental signatory
                    'signed_by'      => $c->signed_by ? ($names[$c->signed_by] ?? null) : null, // HR encoder
                    'signed_date'    => $c->signed_date,
                    'remarks'        => $c->remarks,
                ])->values(),
            ];
        };

        if ($entries === 'all') {
            $separations = $collection->map($mapper)->values();
        } else {
            $separations->getCollection()->transform($mapper);
        }

        return [
            'separations' => $separations,
            'filter'      => self::filters(),
        ];
    }

    private static function filters(): array
    {
        $types = ['Resignation', 'Termination', 'Retirement', 'End of Contract', 'AWOL'];
        $statuses = ['Filed', 'Approved', 'For Clearance', 'Cleared', 'Endorsed', 'Completed'];

        $departments = Unit::where('id', '<>', 1)
            ->orderBy('name')
            ->pluck('name')
            ->map(fn ($name) => ['id' => $name, 'text' => $name])
            ->values();

        return [
            'types'       => array_map(fn ($t) => ['id' => $t, 'text' => $t], $types),
            'statuses'    => array_map(fn ($s) => ['id' => $s, 'text' => $s], $statuses),
            'departments' => $departments,
            'employees'   => HandleGlobal::getFilterEmployees(),
        ];
    }
}
