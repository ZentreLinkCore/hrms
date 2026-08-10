<?php

namespace App\Queries\Timesheet;

use App\Queries\Query;
use Illuminate\Support\Facades\DB;

class GetApplicationStatisticsQuery extends Query
{
    public static function execute($type, $params = [])
    {
        $search     = $params['search'] ?? null;
        $department = $params['department'] ?? null;
        $periodId   = $params['pay_period'] ?? null;
        $idacct     = $params['idacct'] ?? null;

        $tableMap = [
            'leaves'       => 'app_leave',
            'logsheet'     => 'app_adjustment',
            'obt'          => 'app_obt',
            'overtime'     => 'app_overtime',
            'change-shift' => 'app_shift',
        ];

        if ($type === 'cancelled') {
            // Count breakdown across categories for cancelled page
            $unionQuery = DB::table('app_leave')->select('id', DB::raw("'leaves' as cat"))->whereNotNull('cancel_at')
                ->when($idacct, fn($q) => $q->where('idacct', $idacct))
                ->unionAll(DB::table('app_adjustment')->select('id', DB::raw("'logsheet' as cat"))->whereNotNull('cancel_at')->when($idacct, fn($q) => $q->where('idacct', $idacct)))
                ->unionAll(DB::table('app_obt')->select('id', DB::raw("'obt' as cat"))->whereNotNull('cancel_at')->when($idacct, fn($q) => $q->where('idacct', $idacct)))
                ->unionAll(DB::table('app_overtime')->select('id', DB::raw("'overtime' as cat"))->whereNotNull('cancel_at')->when($idacct, fn($q) => $q->where('idacct', $idacct)))
                ->unionAll(DB::table('app_shift')->select('id', DB::raw("'change-shift' as cat"))->whereNotNull('cancel_at')->when($idacct, fn($q) => $q->where('idacct', $idacct)));

            $total = DB::table(DB::raw("({$unionQuery->toSql()}) AS u"))->mergeBindings($unionQuery)->count();
            $leaves = DB::table('app_leave')->whereNotNull('cancel_at')->when($idacct, fn($q) => $q->where('idacct', $idacct))->count();
            $logsheet = DB::table('app_adjustment')->whereNotNull('cancel_at')->when($idacct, fn($q) => $q->where('idacct', $idacct))->count();
            $overtime = DB::table('app_overtime')->whereNotNull('cancel_at')->when($idacct, fn($q) => $q->where('idacct', $idacct))->count();

            return [
                'total'       => $total,
                'pending'     => $leaves,
                'approved'    => $logsheet,
                'disapproved' => $overtime,
                'cancelled'   => $total,
            ];
        }

        $table = $tableMap[$type] ?? 'app_leave';

        $buildBaseQuery = function () use ($table, $search, $department, $periodId, $idacct) {
            $q = DB::table("{$table} AS a")
                ->leftJoin('vw_accounts_details AS wad', 'a.idacct', '=', 'wad.id');

            if ($idacct) {
                $q->where('a.idacct', $idacct);
            }

            if ($search) {
                $q->where(function ($sq) use ($search) {
                    $sq->where('wad.empid', 'like', "%{$search}%")
                       ->orWhere('wad.fullname', 'like', "%{$search}%")
                       ->orWhere('wad.unit', 'like', "%{$search}%")
                       ->orWhere('a.docnumber', 'like', "%{$search}%")
                       ->orWhere('a.remarks', 'like', "%{$search}%");
                });
            }

            if ($department && $department !== 'all' && $department !== 'All Departments') {
                $q->where('wad.unit', $department);
            }

            if ($periodId && $periodId !== 'all') {
                $payPeriod = DB::table('payroll_period')->where('id', $periodId)->first();
                if ($payPeriod && !empty($payPeriod->period_start) && !empty($payPeriod->period_end)) {
                    $q->where(function ($subQ) use ($periodId, $payPeriod) {
                        $subQ->where('a.idpayperiod', $periodId)
                             ->orWhereBetween('a.date', [$payPeriod->period_start, $payPeriod->period_end]);
                    });
                } else {
                    $q->where('a.idpayperiod', $periodId);
                }
            }

            return $q;
        };

        $total       = $buildBaseQuery()->count();
        $pending     = $buildBaseQuery()->where('a.status', 0)->whereNull('a.cancel_at')->count();
        $approved    = $buildBaseQuery()->where('a.status', 1)->whereNull('a.cancel_at')->count();
        $disapproved = $buildBaseQuery()->where('a.status', 2)->whereNull('a.cancel_at')->count();
        $cancelled   = $buildBaseQuery()->whereNotNull('a.cancel_at')->count();

        return [
            'total'       => $total,
            'pending'     => $pending,
            'approved'    => $approved,
            'disapproved' => $disapproved,
            'cancelled'   => $cancelled,
        ];
    }
}
