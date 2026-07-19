<?php

namespace App\Domain\Queries\Payroll;

use App\Domain\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\Company;
use App\Models\PayrollRunDetail;
use App\Models\YtdDetail;
use Exception;

class GetBir2316CertificateQuery extends Query
{
    /**
     * Build the full BIR Form 2316 certificate payload for one employee/year,
     * sourced from the persisted year-end annualization record (ytd_details,
     * written by ProcessYearEndHandler) plus employee/employer header data.
     *
     * Known data-model gaps (not yet broken out anywhere in the payroll pipeline,
     * so these read as 0 until a dedicated feature computes them):
     *   - bs250kbelow (basic salary ≤ ₱250k exemption)
     *   - deminimis   (de minimis benefits)
     *   - nontaxsof   (other non-taxable salaries/compensation)
     * `max90k` (13th month non-taxable, item 34) IS available — sourced from the
     * cycle='13th' payroll_run_detail.breakdown_json for the same year, when present.
     *
     * @param array $params { empid: string, year?: int }
     * @throws Exception when the employee or their year-end record isn't found
     */
    public static function execute($params = [])
    {
        if (empty($params['empid'])) {
            throw new Exception('Employee ID (empid) is required.');
        }

        $employee = AccountDetailVW::where('empid', $params['empid'])->first();
        if (!$employee) {
            throw new Exception("Employee {$params['empid']} not found.");
        }

        $year = !empty($params['year'])
            ? (int) $params['year']
            : (int) (YtdDetail::where('idacct', $employee->id)->max('year') ?? date('Y'));

        $ytd = YtdDetail::where('idacct', $employee->id)->where('year', $year)->first();
        if (!$ytd) {
            throw new Exception("No finalized BIR 2316 record for {$params['empid']} in {$year}. Run Year-End Processing first.");
        }

        $company = Company::find(1);

        // 13th month breakdown (non_taxable / taxable) for item 34 — see ProcessThirteenthMonthPayHandler.
        $thirteenthDetail = PayrollRunDetail::query()
            ->join('payroll_run', 'payroll_run_detail.idpayrun', '=', 'payroll_run.id')
            ->join('payroll_period', 'payroll_run.idpayperiod', '=', 'payroll_period.id')
            ->where('payroll_run.cycle', '13th')
            ->where('payroll_period.year_end', $year)
            ->where('payroll_run_detail.idacct', $employee->id)
            ->select('payroll_run_detail.breakdown_json')
            ->first();

        $thirteenthMonth = null;
        $max90k = (float) ($ytd->max90k ?? 0);
        if ($thirteenthDetail && $thirteenthDetail->breakdown_json) {
            $bd = $thirteenthDetail->breakdown_json;
            $thirteenthMonth = [
                'non_taxable' => (float) ($bd['non_taxable'] ?? 0),
                'taxable'     => (float) ($bd['taxable'] ?? 0),
            ];
            $max90k = $thirteenthMonth['non_taxable'];
        }

        $previousEmployer = null;
        if (!empty($ytd->prev_employername)) {
            $previousEmployer = [
                'prev_employername'         => $ytd->prev_employername,
                'prev_regaddr'               => $ytd->prev_regaddr,
                'prev_tin'                   => $ytd->prev_tin,
                'prev_code'                  => $ytd->prev_code,
                'prev_gross_amount'          => (float) $ytd->prev_gross_amount,
                'prev_taxincome'             => (float) $ytd->prev_taxincome,
                'prev_nontaxincome'          => (float) $ytd->prev_nontaxincome,
                'prev_additional_exclusion'  => (float) $ytd->prev_additional_exclusion,
                'prev_13th_month_pay'        => (float) $ytd->prev_13th_month_pay,
                'prev_deminimis'             => (float) $ytd->prev_deminimis,
                'prev_wtax'                  => (float) $ytd->prev_wtax,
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
                // Mirrors vw_accounts_details' own `address` column logic (addr_flag=1 → permanent
                // address, else current address) so the zip always matches whichever address string
                // is actually being shown in Fields 6/6B.
                'zip_code'         => ((int) ($employee->addr_flag ?? 0) === 1)
                    ? $employee->per_code
                    : $employee->addr_code,
                'hire_date'        => $employee->hire_date,
                'separation_date'  => $employee->separation_date,
                'contact_number'   => $employee->contact_number,
            ],

            'year'               => $year,
            'gross_amount'       => (float) $ytd->gross_amount,
            'gov_contri'         => (float) $ytd->gov_contri,
            'nontaxincome'       => (float) $ytd->nontaxincome,
            'bs250kbelow'        => (float) ($ytd->bs250kbelow ?? 0),
            'max90k'             => $max90k,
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
