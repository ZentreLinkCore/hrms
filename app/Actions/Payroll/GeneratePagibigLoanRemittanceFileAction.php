<?php

namespace App\Actions\Payroll;

/**
 * GeneratePagibigLoanRemittanceFileAction
 *
 * Produces a Pag-IBIG Short-Term Loan Remittance File (STLRF) in CSV format
 * for upload to the Pag-IBIG Fund employer portal.
 *
 * The STLRF CSV covers:
 *   - Pag-IBIG Multi-Purpose Loans (HDMF-MPL)
 *   - Pag-IBIG Calamity Loans (HDMF-CAL)
 *
 * CSV Layout (as per Pag-IBIG STLRF specification):
 *   MID_NO, EMPLOYEE_NAME, LOAN_ACCOUNT_NO, AMOUNT_DUE
 */
class GeneratePagibigLoanRemittanceFileAction
{
    /**
     * Execute the Pag-IBIG STLRF file generation.
     *
     * @param array $payload
     *   'company'   => ['name'=>..., 'pagibig_employer_no'=>...]
     *   'loans'     => [['fullname'=>..., 'gov_ids'=>['pagibig_no'=>...], 'loan_type'=>['code'=>...], 'reference_no'=>..., 'deduction_amount'=>...], ...]
     *   'year'      => int
     *   'month'     => int
     * @return string  CSV file content
     */
    public static function execute(array $payload): string
    {
        $company   = $payload['company']   ?? [];
        $loans     = $payload['loans']     ?? [];
        $year      = (int) ($payload['year']  ?? now()->year);
        $month     = (int) ($payload['month'] ?? now()->month);

        $monthName   = date('F', mktime(0, 0, 0, $month, 1, $year));
        $employerMid = $company['pagibig_employer_no'] ?? '';
        $companyName = $company['name'] ?? 'EMPLOYER';

        $lines = [];

        // File Header
        $lines[] = implode(',', [
            '"EMPLOYER_MID_NO"',
            '"EMPLOYER_NAME"',
            '"REPORTING_MONTH"',
            '"REPORTING_YEAR"',
        ]);
        $lines[] = implode(',', [
            '"' . $employerMid . '"',
            '"' . $companyName . '"',
            '"' . $monthName . '"',
            '"' . $year . '"',
        ]);
        $lines[] = ''; // blank separator

        // Detail header
        $lines[] = implode(',', [
            '"MID_NO"',
            '"EMPLOYEE_NAME"',
            '"LOAN_ACCOUNT_NO"',
            '"LOAN_TYPE"',
            '"AMOUNT_DUE"',
        ]);

        // Filter HDMF loans only (HDMF-MPL, HDMF-CAL)
        $hdmfLoans = array_filter($loans, fn($l) => str_starts_with($l['loan_type']['code'] ?? '', 'HDMF'));

        $totalAmount = 0.00;
        foreach ($hdmfLoans as $loan) {
            $midNo    = $loan['gov_ids']['pagibig_no'] ?? '';
            $name     = str_replace('"', '""', $loan['fullname'] ?? '');
            $refNo    = $loan['reference_no'] ?? '';
            $loanCode = $loan['loan_type']['desc'] ?? $loan['loan_type']['code'] ?? '';
            $amount   = (float) ($loan['deduction_amount'] ?? 0);

            $lines[] = implode(',', [
                '"' . $midNo . '"',
                '"' . $name . '"',
                '"' . $refNo . '"',
                '"' . $loanCode . '"',
                number_format($amount, 2, '.', ''),
            ]);

            $totalAmount += $amount;
        }

        // Control total footer
        $lines[] = '';
        $lines[] = implode(',', [
            '"TOTAL_RECORDS"',
            '"TOTAL_AMOUNT_DUE"',
        ]);
        $lines[] = implode(',', [
            count($hdmfLoans),
            number_format($totalAmount, 2, '.', ''),
        ]);

        return implode("\r\n", $lines) . "\r\n";
    }
}
