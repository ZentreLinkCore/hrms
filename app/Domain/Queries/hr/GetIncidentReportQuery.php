<?php

namespace App\Domain\Queries\hr;

use App\Domain\Queries\Query;
use App\Models\IncidentReport;

class GetIncidentReportQuery extends Query
{
    public static function execute($params = [])
    {
        $query = IncidentReport::query();

        // 1. Filter by Status
        if (isset($params['status']) && $params['status'] !== 'all') {
            $query->where('status', $params['status']);
        }

        // 2. Filter by Severity
        if (isset($params['severity']) && $params['severity'] !== 'all') {
            $query->where('severity', $params['severity']);
        }

        // 3. Search Query
        if (!empty($params['search'])) {
            $search = $params['search'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('ir_number', 'like', "%{$search}%")
                  ->orWhere('reported_by', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%");
            });
        }

        // Order by reported_at desc, then created_at desc
        $query->orderBy('reported_at', 'desc')->orderBy('created_at', 'desc');

        $entries = $params['entries'] ?? 10;

        if ($entries === 'all') {
            return $query->get();
        }

        return $query->paginate((int) $entries);
    }
}
