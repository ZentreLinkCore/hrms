<?php

namespace App\Domain\Queries\Payroll;

use App\Domain\Queries\Query;
use App\Models\AccountDetailVW;
use App\Models\PayPeriod;

class GetBir2316RosterQuery extends Query
{
    /**
     * Fetch the BIR Form 2316 roster for a given calendar year — one row per
     * employee with a finalized year-end annualization record (ytd_details),
     * reshaped from GetYearEndRosterQuery into the Bir2316Employee contract.
     *
     * @param array $params { year?: int }
     */
    public static function execute($params = [])
    {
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

        $yearEnd = GetYearEndRosterQuery::execute(['year' => $year]);

        $empIds = collect($yearEnd['employees'])->pluck('empid')->toArray();

        $tinByEmpid = AccountDetailVW::whereIn('empid', $empIds)
            ->pluck('tin_no', 'empid');

        // Only employees with a persisted year-end record (payroll_status !== 'Pending')
        // actually have a BIR 2316 to show — "Pending" employees haven't been annualized yet.
        $employees = collect($yearEnd['employees'])
            ->filter(fn ($e) => $e['payroll_status'] !== 'Pending')
            ->map(function ($e) use ($tinByEmpid) {
                return [
                    'empid'          => $e['empid'],
                    'fullname'       => $e['fullname'],
                    'tin_no'         => $tinByEmpid[$e['empid']] ?? null,
                    'unit'           => $e['unit'],
                    'position'       => $e['position'],
                    'taxbasicsalary' => (float) $e['ytd_taxable'],
                    'tax_due'        => (float) $e['annual_tax_due'],
                    'tax_refund'     => max(0.0, round(-$e['adjustment'], 2)),
                    'tax_payable'    => max(0.0, round($e['adjustment'], 2)),
                    'wtax'           => (float) $e['ytd_tax_withheld'],
                    // Every row here already survived the Pending filter above, i.e. it has a
                    // persisted ytd_details record — the certificate exists and is viewable
                    // regardless of whether the year-end *period* has been administratively
                    // locked/closed yet (that's a separate, batch-level action).
                    'is_finalized'   => in_array($e['payroll_status'], ['Processed', 'Closed'], true),
                ];
            })
            ->values();

        return [
            'year'      => $year,
            'years'     => $years->toArray(),
            'employees' => $employees->toArray(),
            'count'     => $employees->count(),
        ];
    }
}
