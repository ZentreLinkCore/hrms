<?php

namespace App\Domain\Queries\hr;

use App\Domain\Queries\Query;
use App\Models\BiometricDevice;

class GetBiometricDeviceQuery extends Query
{
    /**
     * Execute the query with filters.
     *
     * @param array $params
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator|\Illuminate\Database\Eloquent\Collection
     */
    public static function execute($params = [])
    {
        $query = BiometricDevice::query();

        // 1. Filter by Status
        if (isset($params['status']) && $params['status'] !== 'all') {
            $query->where('status', $params['status']);
        }

        // 2. Search Query (supports searching location and serial_no)
        if (!empty($params['search'])) {
            $search = $params['search'];
            $query->where(function ($q) use ($search) {
                $q->where('location', 'like', "%{$search}%")
                  ->orWhere('serial_no', 'like', "%{$search}%");
            });
        }

        // Order by last_update desc, then created_at desc
        $query->orderBy('last_update', 'desc')->orderBy('created_at', 'desc');

        $entries = $params['entries'] ?? 10;

        if ($entries === 'all') {
            return $query->get();
        }

        return $query->paginate((int) $entries);
    }
}
