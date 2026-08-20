<?php

namespace App\Queries\Incident;

use App\Queries\Query;
use App\Models\IncidentReport;

class GetIncidentReportStatsQuery extends Query
{
    public static function execute($params = [])
    {
        $raw = IncidentReport::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN status = 'open' THEN 1 ELSE 0 END) as `open`,
            SUM(CASE WHEN status = 'investigating' THEN 1 ELSE 0 END) as `investigating`,
            SUM(CASE WHEN severity = 'critical' THEN 1 ELSE 0 END) as `critical`,
            SUM(CASE WHEN status IN ('resolved', 'closed') THEN 1 ELSE 0 END) as `resolved`
        ")->first();

        return [
            'total'         => (int) ($raw->total ?? 0),
            'open'          => (int) ($raw->open ?? 0),
            'investigating' => (int) ($raw->investigating ?? 0),
            'critical'      => (int) ($raw->critical ?? 0),
            'resolved'      => (int) ($raw->resolved ?? 0),
        ];
    }
}
