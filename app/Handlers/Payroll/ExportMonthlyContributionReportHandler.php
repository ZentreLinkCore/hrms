<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Models\Company;
use App\Queries\Payroll\GetMonthlyContributionReportQuery;
use App\Actions\Payroll\GenerateSssRemittanceFileAction;
use App\Actions\Payroll\GeneratePhilhealthRemittanceFileAction;
use App\Actions\Payroll\GeneratePagibigRemittanceFileAction;
use Exception;

/**
 * ExportMonthlyContributionReportHandler
 *
 * Fetches the full (unpaginated) contribution dataset and streams a downloadable
 * file in the format requested (csv | excel | txt) for the target agency.
 *
 * Delegates agency-specific text file formatting to dedicated Action classes:
 *   - GenerateSssRemittanceFileAction        (SSS R-3 Electronic Media File)
 *   - GeneratePhilhealthRemittanceFileAction (PhilHealth EPRS CSV)
 *   - GeneratePagibigRemittanceFileAction    (Pag-IBIG MCRF CSV)
 */
class ExportMonthlyContributionReportHandler extends Handler
{
    /**
     * Execute the export.
     *
     * Parameters:
     *   agency      (string)  sss|philhealth|pagibig|all  (default: all)
     *   format      (string)  csv|excel|txt               (default: csv)
     *   year        (int)     Calendar year
     *   month       (int)     Calendar month 1–12
     *   period_id   (int)     Specific pay period (single-cutoff mode)
     *
     * @param  array  $params
     * @return \Illuminate\Http\Response|\Symfony\Component\HttpFoundation\StreamedResponse
     * @throws Exception
     */
    public static function execute($params = [])
    {
        $agency = $params['agency']  ?? 'all';
        $format = $params['format']  ?? 'csv';
        $year   = (int) ($params['year']  ?? now()->year);
        $month  = (int) ($params['month'] ?? now()->month);

        // Validate inputs
        if (!in_array($agency, ['sss', 'philhealth', 'pagibig', 'all'])) {
            throw new Exception("Invalid agency. Must be one of: sss, philhealth, pagibig, all.");
        }
        if (!in_array($format, ['csv', 'txt'])) {
            throw new Exception("Invalid export format. Supported: csv, txt.");
        }

        // Fetch full dataset (no pagination limit)
        $report = GetMonthlyContributionReportQuery::execute(array_merge($params, [
            'per_page' => 999999,
            'page'     => 1,
        ]));

        $employees = $report['employees'] ?? [];
        if (empty($employees)) {
            throw new Exception("No contribution records found for the selected period.");
        }

        // Fetch company info for file headers
        $companyRow = Company::first();
        $company = [
            'name'                   => $companyRow->companyname ?? $companyRow->employername ?? 'Company',
            'sss_employer_no'        => $companyRow->idsss    ?? '',
            'philhealth_employer_no' => $companyRow->idhealth ?? '',
            'pagibig_employer_no'    => $companyRow->idibig   ?? '',
        ];

        $payload = [
            'company'   => $company,
            'employees' => $employees,
            'year'      => $year,
            'month'     => $month,
        ];

        $monthName = date('F', mktime(0, 0, 0, $month, 1, $year));

        // Dispatch to the correct agency Action
        switch ($agency) {
            case 'sss':
                $content  = GenerateSssRemittanceFileAction::execute($payload);
                $filename = "SSS_R3_{$year}_{$monthName}.csv";
                $mime     = 'text/csv';
                break;

            case 'philhealth':
                $content  = GeneratePhilhealthRemittanceFileAction::execute($payload);
                $filename = "PhilHealth_EPRS_{$year}_{$monthName}.csv";
                $mime     = 'text/csv';
                break;

            case 'pagibig':
                $content  = GeneratePagibigRemittanceFileAction::execute($payload);
                $filename = "PagIBIG_MCRF_{$year}_{$monthName}.csv";
                $mime     = 'text/csv';
                break;

            case 'all':
            default:
                // For 'all' — generate a consolidated CSV with all agencies interleaved
                $content  = self::generateConsolidatedCsv($payload);
                $filename = "MonthlyContributions_{$year}_{$monthName}_All.csv";
                $mime     = 'text/csv';
                break;
        }

        // Stream the file download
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
     * Generate a consolidated CSV for the "All Agencies" export showing
     * SSS, PhilHealth, and Pag-IBIG amounts side by side per employee.
     */
    private static function generateConsolidatedCsv(array $payload): string
    {
        $employees = $payload['employees'];

        $lines = [];

        // Header
        $lines[] = implode(',', [
            '"EMP_ID"', '"EMPLOYEE_NAME"', '"DEPARTMENT"', '"POSITION"',
            '"SSS_NO"', '"SSS_EE"', '"SSS_ER"', '"SSS_EC"', '"SSS_WISP_EE"', '"SSS_WISP_ER"', '"SSS_TOTAL"',
            '"PHIC_NO"', '"PHIC_EE"', '"PHIC_ER"', '"PHIC_TOTAL"',
            '"HDMF_NO"', '"HDMF_EE"', '"HDMF_ER"', '"HDMF_TOTAL"',
            '"TOTAL_EE_DEDUCTION"', '"TOTAL_ER_LIABILITY"', '"GRAND_TOTAL"',
        ]);

        foreach ($employees as $emp) {
            $sss     = $emp['sss']     ?? [];
            $phic    = $emp['philhealth'] ?? [];
            $hdmf    = $emp['pagibig'] ?? [];
            $govIds  = $emp['gov_ids'] ?? [];

            $lines[] = implode(',', [
                '"' . ($emp['empid']    ?? '') . '"',
                '"' . ($emp['fullname'] ?? '') . '"',
                '"' . ($emp['unit']     ?? '') . '"',
                '"' . ($emp['position'] ?? '') . '"',

                '"' . ($govIds['sss_no'] ?? '') . '"',
                number_format((float) ($sss['ee']      ?? 0), 2, '.', ''),
                number_format((float) ($sss['er']      ?? 0), 2, '.', ''),
                number_format((float) ($sss['ec']      ?? 0), 2, '.', ''),
                number_format((float) ($sss['wisp_ee'] ?? 0), 2, '.', ''),
                number_format((float) ($sss['wisp_er'] ?? 0), 2, '.', ''),
                number_format((float) ($sss['total']   ?? 0), 2, '.', ''),

                '"' . ($govIds['philhealth_no'] ?? '') . '"',
                number_format((float) ($phic['ee']    ?? 0), 2, '.', ''),
                number_format((float) ($phic['er']    ?? 0), 2, '.', ''),
                number_format((float) ($phic['total'] ?? 0), 2, '.', ''),

                '"' . ($govIds['pagibig_no'] ?? '') . '"',
                number_format((float) ($hdmf['ee']    ?? 0), 2, '.', ''),
                number_format((float) ($hdmf['er']    ?? 0), 2, '.', ''),
                number_format((float) ($hdmf['total'] ?? 0), 2, '.', ''),

                number_format((float) ($emp['total_employee_deduction'] ?? 0), 2, '.', ''),
                number_format((float) ($emp['total_employer_liability']  ?? 0), 2, '.', ''),
                number_format((float) ($emp['total_remittance']          ?? 0), 2, '.', ''),
            ]);
        }

        return implode("\r\n", $lines) . "\r\n";
    }
}
