<?php

namespace App\Queries\Timesheet;

use App\Queries\Query;
use Illuminate\Support\Facades\DB;

class GetCancelledApplicationsQuery extends Query
{
    public static function execute($params = [])
    {
        $search     = $params['search'] ?? null;
        $department = $params['department'] ?? null;
        $periodId   = $params['pay_period'] ?? null;
        $category   = $params['extra_filter'] ?? ($params['application_type'] ?? null);
        $idacct     = $params['idacct'] ?? null;
        $page       = (int)($params['page'] ?? 1);
        $perPage    = (int)($params['per_page'] ?? ($params['entries'] ?? 10));
        if ($perPage <= 0) {
            $perPage = 10;
        }

        // Subqueries for union across all 5 app_* tables
        $leavesQuery = DB::table('app_leave AS a')
            ->select([
                'a.id',
                'a.docnumber',
                'a.idacct',
                'a.date',
                'a.remarks',
                'a.file',
                'a.idpayperiod',
                'a.cancelby',
                'a.cancel_at',
                'a.cancel_reason',
                'a.date_approve',
                'a.status',
                'a.created_at',
                DB::raw("'leaves' AS application_type"),
                DB::raw("'Leave Filing' AS application_type_label"),
            ])
            ->whereNotNull('a.cancel_at')
            ->when($idacct, fn($q) => $q->where('a.idacct', $idacct));

        $logsheetQuery = DB::table('app_adjustment AS a')
            ->select([
                'a.id',
                'a.docnumber',
                'a.idacct',
                'a.date',
                'a.remarks',
                'a.file',
                'a.idpayperiod',
                'a.cancelby',
                'a.cancel_at',
                'a.cancel_reason',
                'a.date_approve',
                'a.status',
                'a.created_at',
                DB::raw("'logsheet' AS application_type"),
                DB::raw("'Logsheet Adjustment' AS application_type_label"),
            ])
            ->whereNotNull('a.cancel_at')
            ->when($idacct, fn($q) => $q->where('a.idacct', $idacct));

        $obtQuery = DB::table('app_obt AS a')
            ->select([
                'a.id',
                'a.docnumber',
                'a.idacct',
                'a.date',
                'a.remarks',
                'a.file',
                'a.idpayperiod',
                'a.cancelby',
                'a.cancel_at',
                'a.cancel_reason',
                'a.date_approve',
                'a.status',
                'a.created_at',
                DB::raw("'obt' AS application_type"),
                DB::raw("'Official Business Trip' AS application_type_label"),
            ])
            ->whereNotNull('a.cancel_at')
            ->when($idacct, fn($q) => $q->where('a.idacct', $idacct));

        $otQuery = DB::table('app_overtime AS a')
            ->select([
                'a.id',
                'a.docnumber',
                'a.idacct',
                'a.date',
                'a.remarks',
                'a.file',
                'a.idpayperiod',
                'a.cancelby',
                'a.cancel_at',
                'a.cancel_reason',
                'a.date_approve',
                'a.status',
                'a.created_at',
                DB::raw("'overtime' AS application_type"),
                DB::raw("'Overtime' AS application_type_label"),
            ])
            ->whereNotNull('a.cancel_at')
            ->when($idacct, fn($q) => $q->where('a.idacct', $idacct));

        $csQuery = DB::table('app_shift AS a')
            ->select([
                'a.id',
                'a.docnumber',
                'a.idacct',
                'a.date',
                'a.remarks',
                'a.file',
                'a.idpayperiod',
                'a.cancelby',
                'a.cancel_at',
                'a.cancel_reason',
                'a.date_approve',
                'a.status',
                'a.created_at',
                DB::raw("'change-shift' AS application_type"),
                DB::raw("'Change Shift' AS application_type_label"),
            ])
            ->whereNotNull('a.cancel_at')
            ->when($idacct, fn($q) => $q->where('a.idacct', $idacct));

        // Apply category filter if specific type requested
        if ($category && $category !== 'all') {
            switch ($category) {
                case 'leaves':
                    $unionQuery = $leavesQuery;
                    break;
                case 'logsheet':
                    $unionQuery = $logsheetQuery;
                    break;
                case 'obt':
                    $unionQuery = $obtQuery;
                    break;
                case 'overtime':
                    $unionQuery = $otQuery;
                    break;
                case 'change-shift':
                    $unionQuery = $csQuery;
                    break;
                default:
                    $unionQuery = $leavesQuery
                        ->unionAll($logsheetQuery)
                        ->unionAll($obtQuery)
                        ->unionAll($otQuery)
                        ->unionAll($csQuery);
            }
        } else {
            $unionQuery = $leavesQuery
                ->unionAll($logsheetQuery)
                ->unionAll($obtQuery)
                ->unionAll($otQuery)
                ->unionAll($csQuery);
        }

        // Wrap union query to perform joins, filters, and pagination
        $baseQuery = DB::table(DB::raw("({$unionQuery->toSql()}) AS u"))
            ->mergeBindings($unionQuery)
            ->leftJoin('vw_accounts_details AS wad', 'u.idacct', '=', 'wad.id')
            ->leftJoin('vw_accounts_details AS cwad', 'u.cancelby', '=', 'cwad.id')
            ->leftJoin('payroll_period AS pp', 'u.idpayperiod', '=', 'pp.id');

        if ($search) {
            $baseQuery->where(function ($sq) use ($search) {
                $sq->where('wad.empid', 'like', "%{$search}%")
                   ->orWhere('wad.fullname', 'like', "%{$search}%")
                   ->orWhere('wad.unit', 'like', "%{$search}%")
                   ->orWhere('u.docnumber', 'like', "%{$search}%")
                   ->orWhere('u.remarks', 'like', "%{$search}%")
                   ->orWhere('u.cancel_reason', 'like', "%{$search}%")
                   ->orWhere('cwad.fullname', 'like', "%{$search}%");
            });
        }

        if ($department && $department !== 'all' && $department !== 'All Departments') {
            $baseQuery->where('wad.unit', $department);
        }

        if ($periodId && $periodId !== 'all') {
            $payPeriod = DB::table('payroll_period')->where('id', $periodId)->first();
            if ($payPeriod && !empty($payPeriod->period_start) && !empty($payPeriod->period_end)) {
                $baseQuery->where(function ($subQ) use ($periodId, $payPeriod) {
                    $subQ->where('u.idpayperiod', $periodId)
                         ->orWhereBetween('u.date', [$payPeriod->period_start, $payPeriod->period_end]);
                });
            } else {
                $baseQuery->where('u.idpayperiod', $periodId);
            }
        }

        $totalRecords = $baseQuery->count();

        $rows = $baseQuery
            ->select([
                'u.id',
                'u.docnumber',
                'u.application_type',
                'u.application_type_label',
                'u.idacct',
                'wad.empid',
                'wad.fullname',
                'wad.unit',
                'wad.position',
                'u.date',
                'u.remarks',
                'u.file',
                'u.idpayperiod',
                'pp.period AS payperiod_name',
                'u.cancelby',
                'cwad.fullname AS canceller_name',
                'u.cancel_at',
                'u.cancel_reason',
                'u.date_approve',
                'u.status',
                'u.created_at',
            ])
            ->orderBy('u.cancel_at', 'desc')
            ->orderBy('u.id', 'desc')
            ->offset(($page - 1) * $perPage)
            ->limit($perPage)
            ->get();

        $data = $rows->map(function ($r) {
            return [
                'id'                     => (int)$r->id,
                'docnumber'              => $r->docnumber,
                'application_type'       => $r->application_type,
                'application_type_label' => $r->application_type_label,
                'idacct'                 => (int)$r->idacct,
                'empid'                  => $r->empid ?: ('EMP-' . $r->idacct),
                'fullname'               => $r->fullname ?: 'Unknown Employee',
                'unit'                   => $r->unit ?: '—',
                'position'               => $r->position ?: '—',
                'date'                   => $r->date,
                'remarks'                => $r->remarks ?: '—',
                'file'                   => $r->file,
                'idpayperiod'            => $r->idpayperiod ? (int)$r->idpayperiod : null,
                'payperiod_name'         => $r->payperiod_name ?: '—',
                'cancelby'               => $r->cancelby ? (int)$r->cancelby : null,
                'canceller_name'         => $r->canceller_name ?: ($r->cancelby ? "User #{$r->cancelby}" : 'System / Filer'),
                'cancel_at'              => $r->cancel_at ? date('Y-m-d H:i', strtotime($r->cancel_at)) : null,
                'cancel_reason'          => $r->cancel_reason ?: '—',
                'date_approve'           => $r->date_approve ? date('Y-m-d H:i', strtotime($r->date_approve)) : null,
                'status'                 => (int)$r->status,
                'status_label'           => 'Cancelled',
                'created_at'             => $r->created_at ? date('Y-m-d H:i', strtotime($r->created_at)) : '—',
            ];
        });

        return [
            'data'     => $data,
            'total'    => $totalRecords,
            'page'     => $page,
            'per_page' => $perPage,
        ];
    }
}
