<?php

namespace App\Queries\Employee;

use App\Queries\Query;
use App\Models\EmployeeHmoInfo;
use App\Models\EmployeeInsuranceInfo;
use App\Actions\Payroll\LookupSssContributionAction;
use App\Actions\Payroll\ComputePhilhealthContributionAction;
use App\Actions\Payroll\ComputePagibigContributionAction;
use App\Handlers\Allowance\HandleEmployeeAllowance;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class GetCompensationDetailsQuery extends Query
{
    public static function execute($params = [])
    {
        $userId = $params['idacct'] ?? Auth::id();

        // --- Employee base info (salary + ID numbers) -----------------------
        $user = DB::table('vw_accounts_details')
            ->select(
                'id', 'salary', 'sss_no', 'hdmf_no', 'philhealth_no',
                'fullname', 'idpaygrp', 'daysmonth'
            )
            ->where('id', $userId)
            ->first();

        $basicSalary    = $user ? (float) $user->salary : 0.00;
        $daysPerMonth   = $user ? (int) ($user->daysmonth ?: 26) : 26;

        // --- Allowances (reuse existing handler) ----------------------------
        $allowanceMethod = config('const.allowance_method');
        $allowanceData   = HandleEmployeeAllowance::getAllowances($userId, $allowanceMethod);

        $allowances      = $allowanceData['allowances'] ?? collect();
        $allowanceTotal  = $allowances->sum('amount');

        // Map to frontend shape: {id, name, amount, frequency}
        $allowancesMapped = $allowances->map(fn($a) => [
            'id'        => $a['id'],
            'name'      => $a['type'],
            'amount'    => (float) $a['amount'],
            'frequency' => 'Monthly',
        ])->values()->toArray();

        // --- Statutory contributions (compute from salary) ------------------
        $year   = (int) date('Y');
        $sss    = LookupSssContributionAction::execute($basicSalary, $year);
        $ph     = ComputePhilhealthContributionAction::execute($basicSalary, $year);
        $pagibig = ComputePagibigContributionAction::execute($basicSalary, 0.00, $year);

        $contributions = [
            'sss' => [
                'employee' => (float) ($sss['total_ee']          ?? 0),
                'employer' => (float) ($sss['total_er']          ?? 0),
                'total'    => (float) ($sss['total_contribution'] ?? 0),
            ],
            'philhealth' => [
                'employee' => (float) ($ph['ee_share']           ?? 0),
                'employer' => (float) ($ph['er_share']           ?? 0),
                'total'    => (float) ($ph['total_contribution'] ?? 0),
            ],
            'pagibig' => [
                'employee' => (float) ($pagibig['total_ee']           ?? 0),
                'employer' => (float) ($pagibig['total_er']           ?? 0),
                'total'    => (float) ($pagibig['total_contribution'] ?? 0),
            ],
        ];

        $totalDeductions = $contributions['sss']['employee']
            + $contributions['philhealth']['employee']
            + $contributions['pagibig']['employee'];

        $salary = [
            'basic_salary'    => $basicSalary,
            'allowance_total' => (float) $allowanceTotal,
            'gross_salary'    => $basicSalary + (float) $allowanceTotal,
            'net_salary'      => max(0, $basicSalary + (float) $allowanceTotal - $totalDeductions),
        ];

        // --- HMO (first active record for employee) -------------------------
        $hmoRow = EmployeeHmoInfo::where('idacct', $userId)
            ->where('status', true)
            ->first();

        $hmo = $hmoRow ? [
            'plan_name'  => $hmoRow->plan_name,
            'member_id'  => $hmoRow->member_id,
            'coverage'   => $hmoRow->coverage,
            'max_limit'  => (float) $hmoRow->max_limit,
            'dependents' => $hmoRow->dependents ?? [],
        ] : null;

        // --- Insurance (first active record for employee) -------------------
        $insRow = EmployeeInsuranceInfo::where('idacct', $userId)
            ->where('status', true)
            ->first();

        $insurance = $insRow ? [
            'provider'        => $insRow->provider,
            'policy_id'       => $insRow->policy_id,
            'coverage_amount' => (float) $insRow->coverage_amount,
            'beneficiaries'   => $insRow->beneficiaries,
            'enrolled_date'   => $insRow->enrolled_date
                ? $insRow->enrolled_date->format('Y-m-d')
                : null,
        ] : null;

        // --- Company Benefits Package (from employee_benefits & benefit_types)
        $benefitsPackage = DB::table('employee_benefits as eb')
            ->join('benefit_types as bt', 'bt.id', '=', 'eb.benefit_type_id')
            ->where('eb.idacct', $userId)
            ->where('eb.status', true)
            ->select(
                'eb.id',
                'bt.id as benefit_type_id',
                'bt.code',
                'bt.name',
                'bt.icon',
                'eb.effective_from',
                'eb.effective_to',
                'eb.status'
            )
            ->orderBy('bt.name')
            ->get()
            ->map(fn($b) => [
                'id'             => $b->id,
                'code'           => $b->code,
                'name'           => $b->name,
                'icon'           => $b->icon ?: 'mdi mdi-gift-outline',
                'effective_from' => $b->effective_from ? date('Y-m-d', strtotime($b->effective_from)) : null,
                'effective_to'   => $b->effective_to ? date('Y-m-d', strtotime($b->effective_to)) : null,
                'status'         => (bool) $b->status,
            ])
            ->values()
            ->toArray();

        return [
            'success' => true,
            'data' => [
                'salary'        => $salary,
                'allowances'    => $allowancesMapped,
                'contributions' => $contributions,
                'benefits'      => $benefitsPackage,
                'hmo'           => $hmo,
                'insurance'     => $insurance,
            ],
        ];
    }
}
