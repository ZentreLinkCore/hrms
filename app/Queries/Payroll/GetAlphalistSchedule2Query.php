<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\YtdDetail;
use App\Models\AccountDetailVW;
use App\Models\PayPeriod;
use App\Models\PayrollRunDetail;
use Illuminate\Support\Facades\DB;

class GetAlphalistSchedule2Query extends Query
{
    /**
     * Fetch BIR Alphalist Schedule 2 - Minimum Wage Earners.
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

        // 2. Query YtdDetail joined with vw_accounts_details and accounts (only MWE)
        $mweQuery = YtdDetail::query()
            ->join('vw_accounts_details', 'ytd_details.idacct', '=', 'vw_accounts_details.id')
            ->join('accounts', 'ytd_details.idacct', '=', 'accounts.id')
            ->where('ytd_details.year', $year)
            ->where('accounts.is_mwe', 1)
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
                'ytd_details.prev_wtax'
            );

        // Apply filters
        if (isset($params['search']) && !empty($params['search'])) {
            $search = strtolower($params['search']);
            $mweQuery->where(function($q) use ($search) {
                $q->where('vw_accounts_details.fullname', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.empid', 'like', "%{$search}%")
                  ->orWhere('vw_accounts_details.tin_no', 'like', "%{$search}%");
            });
        }

        if (isset($params['department']) && !empty($params['department'])) {
            $mweQuery->where('vw_accounts_details.unit', $params['department']);
        }

        $mweEmployees = $mweQuery->get();
        $mweDbIds = $mweEmployees->pluck('id')->toArray();

        if (empty($mweDbIds)) {
            return [
                'year' => $year,
                'years' => $years->toArray(),
                'employees' => [],
                'totals' => [
                    'basic_pay_exempt' => 0.00,
                    'holiday_pay_exempt' => 0.00,
                    'ot_pay_exempt' => 0.00,
                    'night_diff_exempt' => 0.00,
                    'hazard_pay_exempt' => 0.00,
                    'max90k' => 0.00,
                    'deminimis' => 0.00,
                    'gov_contri' => 0.00,
                    'nontaxsof' => 0.00,
                    'nontaxincome' => 0.00,
                    'excess90k' => 0.00,
                    'taxsof' => 0.00,
                    'totaltaxcompincome' => 0.00,
                    'gross_amount' => 0.00,
                    'prev_gross_amount' => 0.00,
                    'prev_nontaxincome' => 0.00,
                    'prev_taxincome' => 0.00,
                    'prev_wtax' => 0.00,
                    'total_taxable_combined' => 0.00,
                    'tax_due' => 0.00,
                    'wtaxjannov' => 0.00,
                    'wtax' => 0.00,
                    'tax_refund' => 0.00,
                    'tax_payable' => 0.00,
                ],
                'count' => 0,
            ];
        }

        // 3. Aggregate exempt pay components from regular cycle payroll run details for the year
        $aggregates = PayrollRunDetail::query()
            ->join('payroll_run', 'payroll_run_detail.idpayrun', '=', 'payroll_run.id')
            ->join('payroll_period', 'payroll_run.idpayperiod', '=', 'payroll_period.id')
            ->where('payroll_run.cycle', 'regular')
            ->where('payroll_period.year_end', $year)
            ->whereIn('payroll_run_detail.idacct', $mweDbIds)
            ->groupBy('payroll_run_detail.idacct')
            ->select(
                'payroll_run_detail.idacct',
                DB::raw('SUM(payroll_run_detail.basic_pay) as basic_pay'),
                DB::raw('SUM(payroll_run_detail.holiday_pay) as holiday_pay'),
                DB::raw('SUM(payroll_run_detail.ot_pay) as ot_pay'),
                DB::raw('SUM(payroll_run_detail.night_diff_pay) as night_diff_pay'),
                DB::raw('MAX(payroll_run_detail.daily_rate) as daily_rate'),
                DB::raw('MAX(payroll_run_detail.salary) as monthly_rate')
            )
            ->get()
            ->keyBy('idacct');

        // 4. Map the employees with aggregated values
        $employees = $mweEmployees->map(function($e) use ($aggregates) {
            $agg = $aggregates->get($e->id);
            $basic = $agg ? (float) $agg->basic_pay : 0.00;
            $holiday = $agg ? (float) $agg->holiday_pay : 0.00;
            $ot = $agg ? (float) $agg->ot_pay : 0.00;
            $night = $agg ? (float) $agg->night_diff_pay : 0.00;
            
            $dailyRate = $agg ? (float) $agg->daily_rate : 0.00;
            $monthlyRate = $agg ? (float) $agg->monthly_rate : 0.00;
            $factor = 313; // Default PH standard working days factor
            $yearlyRate = round($monthlyRate * 12, 2);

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

                // SMW settings
                'smw_day' => $dailyRate,
                'smw_month' => $monthlyRate,
                'smw_year' => $yearlyRate,
                'factor' => $factor,

                // Present Employer Non-Taxable MWE items
                'basic_pay_exempt' => $basic,
                'holiday_pay_exempt' => $holiday,
                'ot_pay_exempt' => $ot,
                'night_diff_exempt' => $night,
                'hazard_pay_exempt' => 0.00, // Hazard pay column doesn't exist, default to 0
                'max90k' => (float)$e->max90k,
                'deminimis' => (float)$e->deminimis,
                'gov_contri' => (float)$e->gov_contri,
                'nontaxsof' => (float)$e->nontaxsof,
                'nontaxincome' => (float)$e->nontaxincome, // Total non-taxable present

                // Taxable items (if any, e.g. commissions/over threshold)
                'excess90k' => (float)$e->excess90k,
                'taxsof' => (float)$e->taxsof,
                'totaltaxcompincome' => (float)$e->totaltaxcompincome, // Total taxable present
                'gross_amount' => (float)$e->gross_amount,

                // Previous Employer
                'prev_employername' => $e->prev_employername,
                'prev_tin' => $e->prev_tin,
                'prev_gross_amount' => (float)$e->prev_gross_amount,
                'prev_nontaxincome' => (float)$e->prev_nontaxincome,
                'prev_taxincome' => (float)$e->prev_taxincome,
                'prev_wtax' => (float)$e->prev_wtax,

                // Combined totals
                'total_taxable_combined' => $totalTaxableComp,
                'substituted_filing' => $substitutedFiling,

                // Tax adjustments
                'tax_due' => (float)$e->tax_due,
                'wtaxjannov' => (float)$e->wtaxjannov,
                'wtaxdec' => (float)$e->wtaxdec,
                'wtax' => (float)$e->wtax,
                'tax_refund' => (float)$e->tax_refund,
                'tax_payable' => (float)$e->tax_payable,
            ];
        });

        // 5. Compute Totals
        $totals = [
            'basic_pay_exempt' => round($employees->sum('basic_pay_exempt'), 2),
            'holiday_pay_exempt' => round($employees->sum('holiday_pay_exempt'), 2),
            'ot_pay_exempt' => round($employees->sum('ot_pay_exempt'), 2),
            'night_diff_exempt' => round($employees->sum('night_diff_exempt'), 2),
            'hazard_pay_exempt' => 0.00,
            'max90k' => round($employees->sum('max90k'), 2),
            'deminimis' => round($employees->sum('deminimis'), 2),
            'gov_contri' => round($employees->sum('gov_contri'), 2),
            'nontaxsof' => round($employees->sum('nontaxsof'), 2),
            'nontaxincome' => round($employees->sum('nontaxincome'), 2),
            'excess90k' => round($employees->sum('excess90k'), 2),
            'taxsof' => round($employees->sum('taxsof'), 2),
            'totaltaxcompincome' => round($employees->sum('totaltaxcompincome'), 2),
            'gross_amount' => round($employees->sum('gross_amount'), 2),
            'prev_gross_amount' => round($employees->sum('prev_gross_amount'), 2),
            'prev_nontaxincome' => round($employees->sum('prev_nontaxincome'), 2),
            'prev_taxincome' => round($employees->sum('prev_taxincome'), 2),
            'prev_wtax' => round($employees->sum('prev_wtax'), 2),
            'total_taxable_combined' => round($employees->sum('total_taxable_combined'), 2),
            'tax_due' => round($employees->sum('tax_due'), 2),
            'wtaxjannov' => round($employees->sum('wtaxjannov'), 2),
            'wtax' => round($employees->sum('wtax'), 2),
            'tax_refund' => round($employees->sum('tax_refund'), 2),
            'tax_payable' => round($employees->sum('tax_payable'), 2),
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
