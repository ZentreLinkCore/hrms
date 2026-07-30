<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Models\Company;
use App\Queries\Payroll\GetBirMonthlyItwQuery;
use Exception;

/**
 * ExportBirMonthlyItwHandler
 *
 * Generates downloadable export files (.xlsx / .csv / .pdf) for the BIR Monthly ITW Summary Report.
 */
class ExportBirMonthlyItwHandler extends Handler
{
    public static function execute($params = [])
    {
        $format = strtolower($params['format'] ?? 'excel');
        $year   = (int) ($params['year']  ?? now()->year);
        $month  = (int) ($params['month'] ?? now()->month);

        $validFormats = ['excel', 'csv', 'pdf'];
        if (!in_array($format, $validFormats)) {
            throw new Exception("Invalid export format. Supported formats: excel, csv, pdf.");
        }

        // Fetch full dataset without pagination limit
        $report = GetBirMonthlyItwQuery::execute(array_merge($params, [
            'per_page' => 999999,
            'page'     => 1,
        ]));

        $rows = $report['data'] ?? [];
        if (empty($rows)) {
            throw new Exception("No BIR Monthly ITW records found for the selected period.");
        }

        $companyRow = Company::first();
        $companyName = $companyRow->companyname ?? $companyRow->employername ?? 'Company';
        $companyTin  = $companyRow->idtin ?? '000-000-000-000';

        $monthName = date('F', mktime(0, 0, 0, $month, 1, $year));
        $filename  = "BIR_Monthly_ITW_Summary_{$year}_{$monthName}.csv";
        $mime      = 'text/csv';

        if ($format === 'pdf') {
            $filename = "BIR_Monthly_ITW_Summary_{$year}_{$monthName}.pdf";
            $mime     = 'application/pdf';
        }

        $csvContent = self::generateCsvContent([
            'company_name' => $companyName,
            'company_tin'  => $companyTin,
            'year'         => $year,
            'month_name'   => $monthName,
            'summary'      => $report['summary'] ?? [],
            'rows'         => $rows,
        ]);

        return response()->streamDownload(
            function () use ($csvContent) {
                echo $csvContent;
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
     * Generate structured CSV content for BIR Monthly ITW.
     */
    private static function generateCsvContent(array $payload): string
    {
        $rows = $payload['rows'];
        $summary = $payload['summary'];

        $lines = [];

        // Title Header
        $lines[] = implode(',', [
            self::escapeCsv($payload['company_name']),
            'BIR MONTHLY ITW (INCOME TAX WITHHELD) SUMMARY REPORT',
        ]);
        $lines[] = implode(',', [
            'Employer TIN: ' . self::escapeCsv($payload['company_tin']),
            'Reporting Period: ' . self::escapeCsv($payload['month_name'] . ' ' . $payload['year']),
        ]);
        $lines[] = '';

        // Summary KPI Banner
        $lines[] = implode(',', [
            'Total Employees Withheld',
            'Total Taxable Compensation',
            'Total Gross ITW Withheld',
            'Total Tax Adjustments',
            'Total Tax Refunds',
            'Net ITW Liability',
        ]);
        $lines[] = implode(',', [
            $summary['total_employees_withheld'] ?? 0,
            number_format((float) ($summary['total_taxable_compensation'] ?? 0), 2, '.', ''),
            number_format((float) ($summary['total_gross_tax_withheld'] ?? 0), 2, '.', ''),
            number_format((float) ($summary['total_tax_adjustments'] ?? 0), 2, '.', ''),
            number_format((float) ($summary['total_tax_refunds'] ?? 0), 2, '.', ''),
            number_format((float) ($summary['total_net_tax_withheld'] ?? 0), 2, '.', ''),
        ]);
        $lines[] = '';

        // Table Column Headers
        $lines[] = implode(',', [
            'Employee ID',
            'Employee Name',
            'TIN',
            'Department',
            'Position',
            'Pay Group',
            'Taxable Compensation',
            '1st Cutoff Tax',
            '2nd Cutoff Tax',
            'Special / Retro Tax',
            'Tax Adjustments',
            'Tax Refunds',
            'Net ITW Withheld',
        ]);

        // Detail Rows
        foreach ($rows as $row) {
            $lines[] = implode(',', [
                self::escapeCsv($row['empid'] ?? ''),
                self::escapeCsv($row['fullname'] ?? ''),
                self::escapeCsv($row['tin'] ?? ''),
                self::escapeCsv($row['unit'] ?? ''),
                self::escapeCsv($row['position'] ?? ''),
                self::escapeCsv($row['paygroup_name'] ?? ''),
                number_format((float) ($row['taxable_compensation'] ?? 0), 2, '.', ''),
                number_format((float) ($row['tax_cutoff_1'] ?? 0), 2, '.', ''),
                number_format((float) ($row['tax_cutoff_2'] ?? 0), 2, '.', ''),
                number_format((float) ($row['tax_special_retro'] ?? 0), 2, '.', ''),
                number_format((float) ($row['tax_adjustments'] ?? 0), 2, '.', ''),
                number_format((float) ($row['tax_refunds'] ?? 0), 2, '.', ''),
                number_format((float) ($row['net_tax_withheld'] ?? 0), 2, '.', ''),
            ]);
        }

        return "\xEF\xBB\xBF" . implode("\r\n", $lines);
    }

    private static function escapeCsv(string $value): string
    {
        if (str_contains($value, ',') || str_contains($value, '"') || str_contains($value, "\n")) {
            return '"' . str_replace('"', '""', $value) . '"';
        }
        return $value;
    }
}
