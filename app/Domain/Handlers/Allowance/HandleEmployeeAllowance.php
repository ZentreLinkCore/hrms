<?php

namespace App\Domain\Handlers\Allowance;

use App\Domain\Handlers\Handler;
use App\Models\EmployeeAllowance;
use App\Models\EmployeeBenefit;
use Illuminate\Support\Facades\DB;

class HandleEmployeeAllowance extends Handler
{
    public static function getAllowances($id, $allowanceMethod, $req = array()){
        $allowanceRows = DB::table('employee_allowances as ea')
            ->leftJoin('allowance_types as at', 'at.id', '=', 'ea.allowance_type_id')
            ->leftJoin('employee_allowance_periods as eap', 'eap.employee_allowance_id', '=', 'ea.id')
            ->where('ea.idacct', $id)
            ->where('ea.status', true)
            ->groupBy('ea.id', 'at.name', 'ea.method', 'ea.amount')
            ->orderBy('ea.id')
            ->select([
                'ea.id',
                'at.name as type',
                'ea.method',
                'ea.amount',
                DB::raw("GROUP_CONCAT(eap.period_code ORDER BY eap.period_code SEPARATOR ',') as periods"),
            ])
            ->get();
        $allowances = $allowanceRows->map(function ($row) {
            $periodMap = ['1' => '1H', '2' => '2H'];
            $periods   = $row->periods
                ? array_values(array_filter(array_map(
                    fn($code) => $periodMap[trim($code)] ?? null,
                    explode(',', $row->periods)
                  )))
                : [];
            return [
                'id'     => $row->id,
                'type'   => $row->type,
                'method' => $row->method,
                'amount' => (float) $row->amount,
                'period' => $periods,
            ];
        })->values();
        $benefits = DB::table('employee_benefits as eb')
            ->leftJoin('benefit_types as bt', 'bt.id', '=', 'eb.benefit_type_id')
            ->where('eb.idacct', $id)
            ->where('eb.status', true)
            ->orderBy('bt.name')
            ->pluck('bt.name')
            ->values();

        $benefits_ids = DB::table('employee_benefits')
            ->where('idacct', $id)
            ->where('status', true)
            ->pluck('benefit_type_id')
            ->values();

        return [
            'allowances'   => $allowances,
            'benefits'     => $benefits,
            'benefits_ids' => $benefits_ids,
        ];
    }
}