<?php

namespace App\Domain\Queries\tk;

use App\Domain\Queries\Query;
use App\Models\Leave;

class GetLeavePoliciesQuery extends Query
{
    public static function execute($params = [])
    {
        $query = Leave::query();

        if (!empty($params['search'])) {
            $search = strtolower($params['search']);
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(type) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(alias) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(description) LIKE ?', ["%{$search}%"]);
            });
        }

        if (isset($params['paid']) && $params['paid'] !== 'All') {
            $isPaid = $params['paid'] === 'Paid' ? 1 : 0;
            $query->where('paid', $isPaid);
        }

        if (isset($params['status']) && $params['status'] !== 'All') {
            $activeVal = $params['status'] === 'Active' ? 'Y' : 'N';
            $query->where('active', $activeVal);
        }

        $leaves = $query->orderBy('id', 'asc')->get();

        return $leaves->map(function ($leave) {
            return [
                'id' => 'POL-' . str_pad($leave->id, 2, '0', STR_PAD_LEFT),
                'db_id' => $leave->id,
                'code' => $leave->alias ?? strtoupper(substr($leave->type, 0, 3)),
                'name' => $leave->type,
                'credits' => (float)round($leave->hours / 8.0, 2),
                'accrual' => $leave->accumulation === 'Yearly' ? 'Lump Sum' : ($leave->accumulation ?? 'Lump Sum'),
                'paid' => (bool)$leave->paid,
                'eligibility' => $leave->eligibility ?? 'All',
                'attachment_threshold' => (int)$leave->attachment_threshold,
                'status' => $leave->active === 'Y' ? 'Active' : 'Inactive',
                'description' => $leave->description ?? '',
            ];
        });
    }
}
