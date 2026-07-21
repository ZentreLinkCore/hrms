<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\YtdDetail;
use App\Models\AccountDetailVW;
use App\Models\PayPeriod;
use Illuminate\Support\Facades\DB;

class GetAlphalistSchedule1Query extends Query
{
    /**
     * Fetch BIR Alphalist Schedule 1 - Regular Employees.
     *
     * @param array $params { year?: int, search?: string, department?: string }
     * @return array
     */
    public static function execute($params = [])
    {
        // 1. Resolve years list and selected year
        $years = PayPeriod::distinct()
            ->whereNotNull('year_end')
            ->orderBy('year_end', 'desc')
            ->pluck('year_end')
            ->map(fn ($y) => (int) $y)
            ->values();

        if ($years->isEmpty()) {
            $years = collect([(int) date('Y')]);
        }

        $year = isset($params['year']) ? (int) $params['year'] : $years->first();

        // 2. Query YtdDetail joined with vw_accounts_details and accounts
        $query = YtdDetail::query()
            ->join('vw_accounts_details', 'ytd_details.idacct', '=', 'vw_accounts_details.id')
            ->join('accounts', 'ytd_details.idacct', '=', 'accounts.id')
            ->where('ytd_details.year', $year)
            ->where(function($q) {
                $q->where('accounts.is_mwe', '!=', 1)
                  ->orWhereNull('accounts.is_mwe');
            })
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.tin_no',
                'vw_accounts_details.address',
                'vw_accounts_details.civil_status',
                'vw_accounts_details.dependents',
                'vw_accounts_details.unit',
                'vw_accounts_details.position',
                'vw_accounts_details.status as emp_status',
                'ytd_details.sdate',
                'ytd_details.edate',
                'ytd_details.gross_amount',
                'ytd_details.nontaxincome',
                'ytd_details.bs250kbelow',
                'ytd_details.max90k',
                'ytd_details.deminimis',
                'ytd_details.nontaxsof',
                'ytd_details.gov_contri',
                'ytd_details.taxbasicsalary',
                'ytd_details.excess90k',
                'ytd_details.taxsof',
                'ytd_details.totaltaxcompincome',
                'ytd_details.tax_due',
                'ytd_details.wtaxjannov',
                'ytd_details.wtaxdec',
                'ytd_details.wtax',
                'ytd_details.tax_refund',
                'ytd_details.tax_payable',
                'ytd_details.prev_employername',
                'ytd_details.prev_tin',
                'ytd_details.prev_gross_amount',
                'ytd_details.prev_nontaxincome',
                'ytd_details.prev_taxincome',
                'ytd_details.prev_wtax',
                'ytd_details.prev_additional_exclusion',
                'ytd_details.prev_13th_month_pay',
                'ytd_details.prev_deminimis',
                'ytd_details.prev_code'
            );

        // Apply filters
        if (isset($params['search']) && !empty($params['search'])) {
            $search = strtolower($params['search']);
            $query->where(function($q) use ($search) {
                $q->where('vw_accounts_details.fullname', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.empid', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.tin_no', 'like', "%{$search}%");
            });
        }

        if (isset($params['department']) && !empty($params['department'])) {
            $query->where('vw_accounts_details.unit', $params['department']);
        }

        $employees = $query->get()->map(function($e) {
            $totalTaxableComp = (float)$e->totaltaxcompincome + (float)$e->prev_taxincome;
            $substitutedFiling = (!empty($e->prev_employername)) ? 'No' : 'Yes';

            return [
                'id' => (int) $e->id,
                'empid' => $e->empid,
                'fullname' => $e->fullname,
                'tin_no' => $e->tin_no,
                'address' => $e->address,
                'civil_status' => $e->civil_status,
                'dependents' => (int) $e->dependents,
                'unit' => $e->unit,
                'position' => $e->position,
                'emp_status' => $e->emp_status === 1 ? 'Active' : 'Inactive',
                'sdate' => $e->sdate,
                'edate' => $e->edate,
                'gross_amount' => (float) $e->gross_amount,
                'nontaxincome' => (float) $e->nontaxincome,
                'bs250kbelow' => (float) $e->bs250kbelow,
                'max90k' => (float) $e->max90k,
                'deminimis' => (float) $e->deminimis,
                'nontaxsof' => (float) $e->nontaxsof,
                'gov_contri' => (float) $e->gov_contri,
                'taxbasicsalary' => (float) $e->taxbasicsalary,
                'excess90k' => (float) $e->excess90k,
                'taxsof' => (float) $e->taxsof,
                'totaltaxcompincome' => (float) $e->totaltaxcompincome,
                'tax_due' => (float) $e->tax_due,
                'wtaxjannov' => (float) $e->wtaxjannov,
                'wtaxdec' => (float) $e->wtaxdec,
                'wtax' => (float) $e->wtax,
                'tax_refund' => (float) $e->tax_refund,
                'tax_payable' => (float) $e->tax_payable,
                'prev_employername' => $e->prev_employername,
                'prev_tin' => $e->prev_tin,
                'prev_gross_amount' => (float) $e->prev_gross_amount,
                'prev_nontaxincome' => (float) $e->prev_nontaxincome,
                'prev_taxincome' => (float) $e->prev_taxincome,
                'prev_wtax' => (float) $e->prev_wtax,
                'total_taxable_combined' => $totalTaxableComp,
                'substituted_filing' => $substitutedFiling,
            ];
        });

        // 3. Compute Totals
        $totals = [
            'gross_amount' => round($employees->sum('gross_amount'), 2),
            'nontaxincome' => round($employees->sum('nontaxincome'), 2),
            'bs250kbelow' => round($employees->sum('bs250kbelow'), 2),
            'max90k' => round($employees->sum('max90k'), 2),
            'deminimis' => round($employees->sum('deminimis'), 2),
            'nontaxsof' => round($employees->sum('nontaxsof'), 2),
            'gov_contri' => round($employees->sum('gov_contri'), 2),
            'taxbasicsalary' => round($employees->sum('taxbasicsalary'), 2),
            'excess90k' => round($employees->sum('excess90k'), 2),
            'taxsof' => round($employees->sum('taxsof'), 2),
            'totaltaxcompincome' => round($employees->sum('totaltaxcompincome'), 2),
            'tax_due' => round($employees->sum('tax_due'), 2),
            'wtaxjannov' => round($employees->sum('wtaxjannov'), 2),
            'wtaxdec' => round($employees->sum('wtaxdec'), 2),
            'wtax' => round($employees->sum('wtax'), 2),
            'tax_refund' => round($employees->sum('tax_refund'), 2),
            'tax_payable' => round($employees->sum('tax_payable'), 2),
            'prev_gross_amount' => round($employees->sum('prev_gross_amount'), 2),
            'prev_nontaxincome' => round($employees->sum('prev_nontaxincome'), 2),
            'prev_taxincome' => round($employees->sum('prev_taxincome'), 2),
            'prev_wtax' => round($employees->sum('prev_wtax'), 2),
            'total_taxable_combined' => round($employees->sum('total_taxable_combined'), 2),
        ];

        return [
            'year' => $year,
            'years' => $years->toArray(),
            'employees' => $employees->toArray(),
            'totals' => $totals,
            'count' => $employees->count(),
        ];
    }
}
