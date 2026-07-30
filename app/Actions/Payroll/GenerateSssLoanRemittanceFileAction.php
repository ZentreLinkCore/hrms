<?php

namespace App\Actions\Payroll;

/**
 * GenerateSssLoanRemittanceFileAction
 *
 * Produces an SSS Loan Remittance file in the SSS ML2 / SBR Electronic Media Format.
 * This is a fixed-width text format accepted by the SSS employer portal for loan
 * repayment remittances (SSS Salary Loan and SSS Calamity Loan).
 *
 * Format specification (simplified ML2 layout):
 *   Each detail record: Employee SSS No. (10) | Name (30) | Amount (12.2) | Loan Type (3) | Ref No. (20)
 *   Header record and Trailer/Control Total record included.
 */
class GenerateSssLoanRemittanceFileAction
{
    /**
     * Execute the SSS ML2 file generation.
     *
     * @param array $payload
     *   'company'   => ['name'=>..., 'sss_employer_no'=>...]
     *   'employees' => [['empid'=>..., 'fullname'=>..., 'gov_ids'=>['sss_no'=>...], 'loan_type'=>['code'=>...], 'reference_no'=>..., 'deduction_amount'=>...], ...]
     *   'year'      => int
     *   'month'     => int
     * @return string  File content (fixed-width text)
     */
    public static function execute(array $payload): string
    {
        $company   = $payload['company']   ?? [];
        $loans     = $payload['loans']     ?? [];
        $year      = (int) ($payload['year']  ?? now()->year);
        $month     = (int) ($payload['month'] ?? now()->month);

        $monthName  = date('F', mktime(0, 0, 0, $month, 1, $year));
        $employerNo = str_pad($company['sss_employer_no'] ?? '', 10);
        $companyName = str_pad(strtoupper($company['name'] ?? 'EMPLOYER'), 30);

        $lines       = [];
        $totalAmount = 0.00;
        $recordCount = 0;

        // Header record
        $lines[] = sprintf(
            'H%-30s%-10s%06d%02d',
            $companyName,
            $employerNo,
            $year,
            $month
        );

        // Filter SSS loans only (SSS-SAL, SSS-CAL)
        $sssLoans = array_filter($loans, fn($l) => str_starts_with($l['loan_type']['code'] ?? '', 'SSS'));

        foreach ($sssLoans as $loan) {
            $sssNo      = str_pad(preg_replace('/[^0-9-]/', '', $loan['gov_ids']['sss_no'] ?? ''), 12);
            $name       = str_pad(strtoupper(substr($loan['fullname'] ?? '', 0, 30)), 30);
            $amount     = (float) ($loan['deduction_amount'] ?? 0);
            $loanCode   = str_pad($loan['loan_type']['code'] ?? '', 8);
            $refNo      = str_pad(substr($loan['reference_no'] ?? '', 0, 20), 20);

            $lines[] = sprintf(
                'D%-12s%-30s%012.2f%-8s%-20s',
                $sssNo,
                $name,
                $amount,
                $loanCode,
                $refNo
            );

            $totalAmount += $amount;
            $recordCount++;
        }

        // Trailer / Control Total record
        $lines[] = sprintf(
            'T%06d%015.2f',
            $recordCount,
            $totalAmount
        );

        return implode("\r\n", $lines) . "\r\n";
    }
}
