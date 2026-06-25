<?php

namespace App\Domain\Queries\tk;

use App\Domain\Queries\Query;
use App\Models\Leave;

class GetLeaveTypesQuery extends Query
{
    public static function execute($params = [])
    {
        $leaves = Leave::orderBy('type', 'asc')->get();

        return $leaves->map(function ($lt) {
            return [
                'id' => $lt->id,
                'code' => strtolower($lt->alias),
                'name' => $lt->type,
                'isPaid' => (bool)$lt->is_paid,
                'isUnpaid' => (bool)$lt->is_unpaid,
                'deductBalance' => (bool)$lt->deduct_balance,
                'isConvertible' => $lt->isconvertible === 'Y',
                'isFinalPayConvertible' => (bool)$lt->is_final_pay_convertible,
                'status' => $lt->active === 'Y' ? 'Active' : 'Inactive',
                'description' => $lt->accumulation ?? "Accumulated leave credits.",
                'icon' => $lt->imgicon ? 'mdi-' . str_replace('.png', '', $lt->imgicon) : 'mdi-palm-tree',
                'color' => $lt->color ?? 'teal'
            ];
        });
    }
}
