<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\PayGroup;
use App\Handlers\HandleGlobal;

class GetPayGroupQuery extends Query
{
    /**
     * Fetch paginated list of Pay Groups with filtering and dropdown options.
     *
     * @param array $params
     * @return array
     */
    public static function execute($params = [])
    {
        $search  = $params['search'] ?? null;
        $group   = $params['group']  ?? null;
        $period  = $params['period'] ?? null;
        $status  = $params['status'] ?? null;
        $entries = (int)($params['entries'] ?? $params['per_page'] ?? 10);

        $query = PayGroup::query()
            ->select(['id', 'code', 'group', 'period', 'flags'])
            ->orderBy('id', 'asc');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('group', 'like', "%{$search}%")
                  ->orWhere('period', 'like', "%{$search}%");
            });
        }

        if (isset($status) && $status !== '' && $status !== null) {
            $query->where('flags', '=', (int)$status);
        }

        if (!empty($group)) {
            $query->where('id', '=', $group);
        }

        if (!empty($period)) {
            $query->where('period', 'like', "%{$period}%");
        }

        $paginated = $query->paginate($entries);

        $paginated->getCollection()->transform(function ($item) {
            $item->statname = $item->flags == 1 ? 'Active' : 'Disable';
            return $item;
        });

        return [
            'list'     => $paginated->total(),
            'paygroup' => $paginated,
            'filter'   => [
                'pay_grp' => HandleGlobal::getFilterPayGroup(),
            ],
            'column'   => 5,
        ];
    }
}
