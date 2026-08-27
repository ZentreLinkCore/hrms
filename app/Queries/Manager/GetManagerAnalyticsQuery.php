<?php

namespace App\Queries\Manager;

use App\Queries\Query;
use App\Queries\ManagementReports\GetManagementReportsQuery;
use Illuminate\Support\Facades\Auth;

/**
 * GetManagerAnalyticsQuery
 *
 * Thin wrapper around GetManagementReportsQuery::getYTD() for the deferred
 * analytics endpoint (Decision 5, spec §4.3).
 *
 * It exists only to:
 *   1. Give the /dashboard/analytics controller method its own named class.
 *   2. Provide a single place to add short-TTL caching later (§8 future work).
 *
 * It contains NO analytics math of its own — all calculations live in getYTD().
 * The alerts[] key must include type: 'danger'|'warning'|'info' so the banner
 * can colour-code them; getYTD() already returns this shape.
 */
class GetManagerAnalyticsQuery extends Query
{
    /**
     * @param  array $params  (currently unused; forwarded for future caching keys)
     * @return array  — getYTD()'s return, passed through unchanged.
     */
    public static function execute($params = []): array
    {
        $userId = Auth::id();
        return GetManagementReportsQuery::getYTD($userId);
    }
}
