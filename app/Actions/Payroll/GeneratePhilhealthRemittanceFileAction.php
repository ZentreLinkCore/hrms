<?php

namespace App\Actions\Payroll;

use App\Actions\Action;

/**
 * GeneratePhilhealthRemittanceFileAction
 *
 * Formats the PhilHealth EPRS (Electronic Premium Reporting System) upload CSV.
 * Output: comma-delimited .csv content for PhilHealth employer portal upload.
 *
 * Column order per EPRS format:
 *   PIN | Last Name | First Name | Middle Name | Premium (EE) | Premium (ER) | Total Premium
 */
class GeneratePhilhealthRemittanceFileAction extends Action
{
    /**
     * Execute PhilHealth EPRS CSV generation.
     *
     * @param  array  $data  Must contain 'company', 'employees', 'year', 'month'.
     * @return string  Raw CSV content string
     */
    public static function execute($data = [])
    {
        $company   = $data['company']   ?? [];
        $employees = $data['employees'] ?? [];
        $year      = (int) ($data['year']  ?? now()->year);
        $month     = (int) ($data['month'] ?? now()->month);

        $periodLabel    = sprintf('%02d/%04d', $month, $year);
        $employerNo     = $company['philhealth_employer_no'] ?? '';
        $employerName   = strtoupper($company['name'] ?? '');

        $lines = [];

        // ── Header Row ─────────────────────────────────────────────────────────
        $lines[] = implode(',', [
            self::q('EMPLOYER_NUMBER'),
            self::q('EMPLOYER_NAME'),
            self::q('PERIOD'),
            self::q('PIN'),
            self::q('LAST_NAME'),
            self::q('FIRST_NAME'),
            self::q('MIDDLE_NAME'),
            self::q('EE_PREMIUM'),
            self::q('ER_PREMIUM'),
            self::q('TOTAL_PREMIUM'),
        ]);

        // ── Detail Rows ────────────────────────────────────────────────────────
        foreach ($employees as $emp) {
            $philhealth = $emp['philhealth'] ?? [];
            $pin        = $emp['gov_ids']['philhealth_no'] ?? '';
            $fullname   = $emp['fullname'] ?? '';

            // Parse name components (stored as "Lastname, Firstname Middlename")
            [$lastName, $restName] = self::parseName($fullname);
            [$firstName, $middleName] = self::splitFirstMiddle($restName);

            $ee    = (float) ($philhealth['ee']    ?? 0);
            $er    = (float) ($philhealth['er']    ?? 0);
            $total = round($ee + $er, 2);

            $lines[] = implode(',', [
                self::q($employerNo),
                self::q($employerName),
                self::q($periodLabel),
                self::q($pin),
                self::q(strtoupper($lastName)),
                self::q(strtoupper($firstName)),
                self::q(strtoupper($middleName)),
                number_format($ee,    2, '.', ''),
                number_format($er,    2, '.', ''),
                number_format($total, 2, '.', ''),
            ]);
        }

        return implode("\r\n", $lines) . "\r\n";
    }

    // ── Helpers ────────────────────────────────────────────────────────────────

    /**
     * Split "Lastname, Firstname Middlename" into [lastName, restName].
     */
    private static function parseName(string $fullname): array
    {
        if (str_contains($fullname, ',')) {
            [$last, $rest] = explode(',', $fullname, 2);
            return [trim($last), trim($rest)];
        }
        // Fallback: no comma — treat entire string as last name
        return [$fullname, ''];
    }

    /**
     * Split "Firstname M." into [firstName, middleName].
     */
    private static function splitFirstMiddle(string $restName): array
    {
        $parts = preg_split('/\s+/', trim($restName), 2);
        return [
            trim($parts[0] ?? ''),
            trim($parts[1] ?? ''),
        ];
    }

    /**
     * Quote a CSV field.
     */
    private static function q(string $value): string
    {
        return '"' . str_replace('"', '""', $value) . '"';
    }
}
