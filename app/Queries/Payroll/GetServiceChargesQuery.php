<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\PayrollServiceCharge;
use Illuminate\Support\Facades\DB;

class GetServiceChargesQuery extends Query
{
    /**
     * Paginated service-charge pool list joined with payroll_period and transactiontype.
     * Response rows match the Gate-1 ServiceChargePool TS interface.
     *
     * Filters:
     *   - search      : string  — period range or transaction type desc
     *   - idpayperiod : int     — filter by pay period
     *   - status      : int     — 0=Draft, 1=Distributed
     *   - per_page    : int     — items per page (default 10)
     *
     * @param array $params
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public static function execute($params = [])
    {
        $search      = $params['search']      ?? null;
        $idpayperiod = $params['idpayperiod'] ?? null;
        $status      = $params['status']      ?? null;
        $perPage     = (int)($params['per_page'] ?? $params['entries'] ?? 10);

        $query = PayrollServiceCharge::query()
            ->leftJoin('payroll_period', 'payroll_period.id', '=', 'payroll_service_charge.idpayperiod')
            ->leftJoin('transactiontype', 'transactiontype.id', '=', 'payroll_service_charge.idtranstype')
            ->leftJoin('accounts as creator', 'creator.id', '=', 'payroll_service_charge.created_by')
            ->select([
                'payroll_service_charge.*',
                DB::raw("CONCAT(payroll_period.period_start, ' - ', payroll_period.period_end) as payperiod_name"),
                'transactiontype.desc  as transtype_name',
                'transactiontype.code  as transtype_code',
                DB::raw("CONCAT(creator.fname, ' ', creator.lname) as created_by_name"),
            ])
            ->orderBy('payroll_service_charge.id', 'desc');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('transactiontype.desc', 'like', "%{$search}%")
                  ->orWhere('payroll_period.period_start', 'like', "%{$search}%")
                  ->orWhere('payroll_period.period_end', 'like', "%{$search}%");
            });
        }

        if (!empty($idpayperiod)) {
            $query->where('payroll_service_charge.idpayperiod', $idpayperiod);
        }

        if ($status !== null && $status !== '') {
            $query->where('payroll_service_charge.status', (int)$status);
        }

        $paginated = $query->paginate($perPage);

        $paginated->getCollection()->transform(function ($pool) {
            return [
                'id'              => $pool->id,
                'idpayperiod'     => $pool->idpayperiod,
                'payperiod_name'  => $pool->payperiod_name ?? 'N/A',
                'idtranstype'     => $pool->idtranstype,
                'transtype_name'  => $pool->transtype_name ?? 'N/A',
                'transtype_code'  => $pool->transtype_code ?? '',
                'pool_amount'     => (float)$pool->pool_amount,
                'method'          => $pool->method,
                'total_weight'    => (float)$pool->total_weight,
                'total_workhours' => (float)$pool->total_workhours,
                'sc_hourly_rate'  => (float)$pool->sc_hourly_rate,
                'headcount'       => (int)$pool->headcount,
                'status'          => (int)$pool->status,
                'created_by_name' => $pool->created_by_name ?? null,
                'created_at'      => optional($pool->created_at)->format('Y-m-d H:i:s'),
                'updated_at'      => optional($pool->updated_at)->format('Y-m-d H:i:s'),
            ];
        });

        return $paginated;
    }
}
