<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\BankSetup;
use App\Handlers\HandleGlobal;

class GetBankListQuery extends Query
{
    /**
     * Fetch paginated list of Bank Setup records with search and filter options.
     *
     * @param array $params
     * @return array
     */
    public static function execute($params = [])
    {
        $search  = $params['search']  ?? null;
        $acronym = $params['acronym'] ?? null;
        $bank    = $params['bank']    ?? null;
        $status  = $params['status']  ?? null;
        $entries = (int)($params['entries'] ?? $params['per_page'] ?? 10);

        $query = BankSetup::query()
            ->select(['id', 'acronym', 'bank', 'status'])
            ->orderBy('id', 'asc');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('acronym', 'like', "%{$search}%")
                  ->orWhere('bank', 'like', "%{$search}%");
            });
        }

        if (isset($status) && $status !== '' && $status !== null) {
            $query->where('status', '=', (int)$status);
        }

        if (!empty($acronym)) {
            $query->where('acronym', '=', $acronym);
        }

        if (!empty($bank)) {
            $query->where('bank', 'like', "%{$bank}%");
        }

        $paginated = $query->paginate($entries);

        $paginated->getCollection()->transform(function ($item) {
            $item->statname = $item->status == 1 ? 'Active' : 'Disable';
            return $item;
        });

        return [
            'list'     => $paginated->total(),
            'banklist' => $paginated,
            'filter'   => [
                'flr_bnklist' => HandleGlobal::getFilterBankList(),
            ],
            'column'   => 4,
        ];
    }
}
