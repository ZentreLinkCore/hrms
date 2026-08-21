<?php

namespace App\Queries\Biometric;

use App\Queries\Query;
use App\Models\BiometricDevice;
use Illuminate\Support\Facades\DB;

class GetBiometricDeviceStatsQuery extends Query
{
    /**
     * Execute a single grouped aggregate query for device stats.
     * Returns { total, online, offline } — one DB round-trip instead of three COUNT(*) calls.
     *
     * @return array{total: int, online: int, offline: int}
     */
    public static function execute($params = []): array
    {
        $rows = BiometricDevice::selectRaw(
            "COUNT(*) as total,
             SUM(CASE WHEN status = 'online'  THEN 1 ELSE 0 END) as online,
             SUM(CASE WHEN status = 'offline' THEN 1 ELSE 0 END) as offline"
        )->first();

        return [
            'total'   => (int) ($rows->total   ?? 0),
            'online'  => (int) ($rows->online  ?? 0),
            'offline' => (int) ($rows->offline ?? 0),
        ];
    }
}
