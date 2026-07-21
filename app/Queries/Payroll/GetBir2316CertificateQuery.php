<?php

namespace App\Queries\Payroll;

use App\Models\AccountDetailVW;
use App\Models\Company;
use App\Models\PayrollRunDetail;
use App\Models\YtdDetail;
use Exception;

class GetBir2316CertificateQuery
{
    /**
     * Fetch all data required for rendering BIR Form 2316 (array or positional signature).
     *
     * @param array|string $params
     * @param int|null $year
     * @return array
     * @throws Exception
     */
    public static function execute($params = [], ?int $year = null): array
    {
        if (is_array($params)) {
            $empId = (string) ($params['empid'] ?? $params['emp_id'] ?? $params['idacct'] ?? '');
            $year  = (int) ($params['year'] ?? date('Y'));
        } else {
            $empId = (string) $params;
            $year  = $year ?? (int) date('Y');
        }

        return self::get($empId, $year);
    }

    /**
     * Fetch all data required for rendering BIR Form 2316.
     *
     * @param string $empId Employee code (empid e.g. "00324") or database primary key ID.
     * @param int $year Assessment year (e.g. 2026).
     * @return array
     * @throws Exception
     */
    public static function get(string $empId, int $year): array
    {
        $employee = AccountDetailVW::query()
            ->where('empid', $empId)
            ->orWhere('id', $empId)
            ->first();

        if (!$employee) {
            throw new Exception("Employee with ID/code '{$empId}' not found.");
        }

        $ytd = YtdDetail::query()
            ->where('idacct', $employee->id)
            ->where('year', $year)
            ->first();

        if (!$ytd) {
            throw new Exception("No YTD detail record found for employee '{$employee->fullname}' for year {$year}. Please run Year-End Processing first.");
        }

        $company = Company::find(1);

        // 13th month breakdown (non_taxable / taxable) for item 34 — see ProcessThirteenthMonthPayHandler.
        $thirteenthDetail = PayrollRunDetail::query()
            ->join('payroll_run', 'payroll_run_detail.idpayrun', '=', 'payroll_run.id')
            ->join('payroll_annual_period', 'payroll_run.idpayperiod', '=', 'payroll_annual_period.id')
            ->where('payroll_run.cycle', '13th')
            ->where('payroll_annual_period.year', $year)
            ->where('payroll_run_detail.idacct', $employee->id)
            ->select('payroll_run_detail.breakdown_json')
            ->first();

        $max90k = (float) ($ytd->max90k ?? 0);
        $thirteenthMonth = null;
        if ($thirteenthDetail && $thirteenthDetail->breakdown_json) {
            $bd = $thirteenthDetail->breakdown_json;
            $thirteenthMonth = [
                'non_taxable' => (float) ($bd['non_taxable'] ?? 0),
                'taxable'     => (float) ($bd['taxable'] ?? 0),
            ];
            if ($max90k <= 0) {
                $max90k = $thirteenthMonth['non_taxable'];
            }
        }

        $previousEmployer = null;
        if (!empty($ytd->prev_employername)) {
            $previousEmployer = [
                'prev_employername'         => $ytd->prev_employername,
                'prev_regaddr'              => $ytd->prev_regaddr,
                'prev_tin'                  => $ytd->prev_tin,
                'prev_code'                 => $ytd->prev_code,
                'prev_gross_amount'         => (float) $ytd->prev_gross_amount,
                'prev_taxincome'            => (float) $ytd->prev_taxincome,
                'prev_nontaxincome'         => (float) $ytd->prev_nontaxincome,
                'prev_additional_exclusion' => (float) $ytd->prev_additional_exclusion,
                'prev_13th_month_pay'       => (float) $ytd->prev_13th_month_pay,
                'prev_deminimis'            => (float) $ytd->prev_deminimis,
                'prev_wtax'                 => (float) $ytd->prev_wtax,
            ];
        }

        return [
            'employer' => [
                'idbir'        => $company?->idbir,
                'rdo'          => $company?->rdo,
                'employername' => $company?->employername ?? $company?->companyname ?? '',
                'addr_bldg'    => $company?->addr_bldg,
                'addr_street'  => $company?->addr_street,
                'addr_brgy'    => $company?->addr_brgy,
                'addr_city'    => $company?->addr_city,
                'addr_prov'    => $company?->addr_prov,
                'addr_code'    => $company?->addr_code,
            ],

            'employee' => [
                'empid'            => $employee->empid,
                'fullname'         => $employee->fullname,
                'tin_no'           => $employee->tin_no,
                'tin_date'         => $employee->tin_date,
                'bdate'            => $employee->bdate,
                'birth_place'      => $employee->birth_place,
                'civil_status'     => $employee->civil_status,
                'dependents'       => (int) ($employee->dependents ?? 0),
                'spouse'           => $employee->spouse,
                'address'          => $employee->address,
                'zip_code'         => ((int) ($employee->addr_flag ?? 0) === 1)
                    ? $employee->per_code
                    : $employee->addr_code,
                'hire_date'        => $employee->hire_date,
                'separation_date'  => $employee->separation_date,
                'contact_number'   => $employee->contact_number,
            ],

            'year'               => $year,
            'sdate'              => $ytd->sdate ?? "{$year}-01-01",
            'edate'              => $ytd->edate ?? "{$year}-12-31",
            'gross_amount'       => (float) $ytd->gross_amount,
            'gov_contri'         => (float) $ytd->gov_contri,
            'nontaxincome'       => (float) $ytd->nontaxincome,
            'bs250kbelow'        => (float) ($ytd->bs250kbelow ?? 0),
            'max90k'             => $max90k,
            'excess90k'          => (float) ($ytd->excess90k ?? 0),
            'taxsof'             => (float) ($ytd->taxsof ?? 0),
            'deminimis'          => (float) ($ytd->deminimis ?? 0),
            'nontaxsof'          => (float) ($ytd->nontaxsof ?? 0),
            'taxbasicsalary'     => (float) $ytd->taxbasicsalary,
            'totaltaxcompincome' => (float) $ytd->totaltaxcompincome,

            'bracket_min' => (float) $ytd->bracket_min,
            'fixed_tax'   => (float) $ytd->fixed_tax,
            'excess'      => (float) $ytd->excess,
            'rate'        => (float) $ytd->rate,
            'tox'         => (float) $ytd->tox,
            'tax_due'     => (float) $ytd->tax_due,
            'wtaxjannov'  => (float) $ytd->wtaxjannov,
            'wtaxdec'     => (float) $ytd->wtaxdec,
            'wtax'        => (float) $ytd->wtax,
            'tax_refund'  => (float) $ytd->tax_refund,
            'tax_payable' => (float) $ytd->tax_payable,

            'thirteenth_month' => $thirteenthMonth,
            'previous_employer' => $previousEmployer,
        ];
    }
}
