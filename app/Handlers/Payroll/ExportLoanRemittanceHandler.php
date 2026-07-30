<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Models\Company;
use App\Queries\Payroll\GetLoanRemittanceQuery;
use App\Actions\Payroll\GenerateSssLoanRemittanceFileAction;
use App\Actions\Payroll\GeneratePagibigLoanRemittanceFileAction;
use Exception;

/**
 * ExportLoanRemittanceHandler
 *
 * Fetches the full (unpaginated) loan remittance dataset and streams a downloadable
 * file in the format requested (csv | excel | sss_txt | pagibig_stlrf).
 *
 * Delegates agency-specific file formatting to dedicated Action classes:
 *   - GenerateSssLoanRemittanceFileAction       (SSS ML2 Electronic Media File)
 *   - GeneratePagibigLoanRemittanceFileAction   (Pag-IBIG STLRF CSV)
 *
 * Parameters:
 *   category      (string)  all|government|company|third_party
 *   format        (string)  csv|excel|sss_txt|pagibig_stlrf (default: csv)
 *   year          (int)     Calendar year
 *   month         (int)     Calendar month 1–12
 *   period_id     (int)     Specific pay period (single-cutoff mode)
 *   loantype_id   (int)     Optional specific loan type filter
 */
class ExportLoanRemittanceHandler extends Handler
{
    public static function execute($params = [])
    {
        $format = $params['format'] ?? 'csv';
        $year   = (int) ($params['year']  ?? now()->year);
        $month  = (int) ($params['month'] ?? now()->month);

        // Validate format
        $validFormats = ['csv', 'excel', 'sss_txt', 'pagibig_stlrf'];
        if (!in_array($format, $validFormats)) {
            throw new Exception("Invalid export format. Supported: " . implode(', ', $validFormats));
        }

        // Fetch full dataset (no pagination limit)
        $report = GetLoanRemittanceQuery::execute(array_merge($params, [
            'per_page' => 999999,
            'page'     => 1,
        ]));

        $loans = $report['loans'] ?? [];
        if (empty($loans)) {
            throw new Exception("No loan remittance records found for the selected period.");
        }

        // Fetch company info for file headers
        $companyRow = Company::first();
        $company = [
            'name'                => $companyRow->companyname    ?? $companyRow->employername ?? 'Company',
            'sss_employer_no'     => $companyRow->idsss          ?? '',
            'pagibig_employer_no' => $companyRow->idibig         ?? '',
        ];

        $monthName = date('F', mktime(0, 0, 0, $month, 1, $year));

        $payload = [
            'company' => $company,
            'loans'   => $loans,
            'year'    => $year,
            'month'   => $month,
        ];

        switch ($format) {

            case 'sss_txt':
                // SSS ML2 fixed-width text file
                $content  = GenerateSssLoanRemittanceFileAction::execute($payload);
                $filename = "SSS_LoanRemittance_ML2_{$year}_{$monthName}.txt";
                $mime     = 'text/plain';
                break;

            case 'pagibig_stlrf':
                // Pag-IBIG STLRF CSV
                $content  = GeneratePagibigLoanRemittanceFileAction::execute($payload);
                $filename = "PagIBIG_STLRF_{$year}_{$monthName}.csv";
                $mime     = 'text/csv';
                break;

            case 'csv':
            default:
                // Consolidated CSV for all loan types
                $content  = self::generateConsolidatedCsv($payload);
                $filename = "LoanRemittance_{$year}_{$monthName}_All.csv";
                $mime     = 'text/csv';
                break;
        }

        // Stream file download
        return response()->streamDownload(
            function () use ($content) {
                echo $content;
            },
            $filename,
            [
                'Content-Type'        => $mime . '; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Cache-Control'       => 'no-store, no-cache',
            ]
        );
    }

    /**
     * Generate a consolidated CSV covering all loan types.
     */
    private static function generateConsolidatedCsv(array $payload): string
    {
        $loans = $payload['loans'];

        $lines = [];

        // Header
        $lines[] = implode(',', [
            '"EMP_ID"', '"EMPLOYEE_NAME"', '"DEPARTMENT"', '"POSITION"',
            '"SSS_NO"', '"PAGIBIG_NO"',
            '"LOAN_CATEGORY"', '"LOAN_TYPE_CODE"', '"LOAN_TYPE_DESC"',
            '"REFERENCE_NO"', '"TERM_SEQ"', '"TERM_TOTAL"',
            '"DEDUCTION_AMOUNT"', '"OUTSTANDING_BALANCE"', '"STATUS"',
            '"MISSING_REF_WARNING"',
        ]);

        foreach ($loans as $loan) {
            $govIds   = $loan['gov_ids']   ?? [];
            $loanType = $loan['loan_type'] ?? [];

            $lines[] = implode(',', [
                '"' . ($loan['empid']    ?? '') . '"',
                '"' . str_replace('"', '""', $loan['fullname'] ?? '') . '"',
                '"' . ($loan['unit']     ?? '') . '"',
                '"' . ($loan['position'] ?? '') . '"',

                '"' . ($govIds['sss_no']    ?? '') . '"',
                '"' . ($govIds['pagibig_no'] ?? '') . '"',

                '"' . ($loanType['category'] ?? '') . '"',
                '"' . ($loanType['code']     ?? '') . '"',
                '"' . ($loanType['desc']     ?? '') . '"',

                '"' . ($loan['reference_no'] ?? '') . '"',
                (int)   ($loan['seq']         ?? 0),
                (int)   ($loan['term_count']  ?? 0),

                number_format((float) ($loan['deduction_amount']    ?? 0), 2, '.', ''),
                number_format((float) ($loan['outstanding_balance'] ?? 0), 2, '.', ''),

                '"' . ($loan['status'] ?? '') . '"',
                ($loan['missing_ref_warning'] ?? false) ? '"YES"' : '"NO"',
            ]);
        }

        return implode("\r\n", $lines) . "\r\n";
    }
}
