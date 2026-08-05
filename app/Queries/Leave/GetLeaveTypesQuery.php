<?php

namespace App\Queries\Leave;

use App\Queries\Query;
use App\Models\Leave;

class GetLeaveTypesQuery extends Query
{
    public static function execute($params = [])
    {
        $leaves = Leave::orderBy('type', 'asc')->get();

        return $leaves->map(function ($lt) {
            return [
                'id'                       => $lt->id,
                'name'                     => $lt->type,
                'alias'                    => $lt->alias,
                'isPaid'                   => (bool)($lt->paid ?? 1),
                'isConvertible'            => $lt->isconvertible === 'Y',
                'isFinalPayConvertible'    => (bool)$lt->is_final_pay_convertible,
                'deductBalance'            => (bool)$lt->deduct_balance,
                'conversionRateMultiplier' => 1.0,
                'status'                   => $lt->active === 'Y' ? 'Active' : 'Inactive',
            ];
        });
    }
}
