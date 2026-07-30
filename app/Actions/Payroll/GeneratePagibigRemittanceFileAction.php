<?php

namespace App\Actions\Payroll;

use App\Actions\Action;

/**
 * GeneratePagibigRemittanceFileAction
 *
 * Formats the Pag-IBIG / HDMF MCRF (Monthly Contribution Remittance Form) CSV.
 * Output: comma-delimited .csv content for Pag-IBIG Virtual Pag-IBIG employer portal upload.
 *
 * Columns per MCRF layout:
 *   MID | Last Name | First Name | Middle Name | Contribution Type | EE | ER | Total
 */
class GeneratePagibigRemittanceFileAction extends Action
{
    // Pag-IBIG Contribution Type Code — MP1 = Mandatory Fund Contribution
    const CONTRIBUTION_TYPE = 'MP1';

    /**
     * Execute Pag-IBIG MCRF CSV generation.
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

        $periodLabel  = sprintf('%02d/%04d', $month, $year);
        $employerNo   = $company['pagibig_employer_no'] ?? '';
        $employerName = strtoupper($company['name'] ?? '');

        $lines = [];

        // ── Header Row ─────────────────────────────────────────────────────────
        $lines[] = implode(',', [
            self::q('EMPLOYER_ID'),
            self::q('EMPLOYER_NAME'),
            self::q('PERIOD'),
            self::q('MID'),
            self::q('LAST_NAME'),
            self::q('FIRST_NAME'),
            self::q('MIDDLE_NAME'),
            self::q('CONTRIBUTION_TYPE'),
            self::q('EE_CONTRIBUTION'),
            self::q('ER_CONTRIBUTION'),
            self::q('TOTAL_CONTRIBUTION'),
        ]);

        // ── Detail Rows ────────────────────────────────────────────────────────
        foreach ($employees as $emp) {
            $pagibig  = $emp['pagibig'] ?? [];
            $mid      = $emp['gov_ids']['pagibig_no'] ?? '';
            $fullname = $emp['fullname'] ?? '';

            [$lastName, $restName]    = self::parseName($fullname);
            [$firstName, $middleName] = self::splitFirstMiddle($restName);

            $ee    = (float) ($pagibig['ee']    ?? 0);
            $er    = (float) ($pagibig['er']    ?? 0);
            $total = round($ee + $er, 2);

            $lines[] = implode(',', [
                self::q($employerNo),
                self::q($employerName),
                self::q($periodLabel),
                self::q($mid),
                self::q(strtoupper($lastName)),
                self::q(strtoupper($firstName)),
                self::q(strtoupper($middleName)),
                self::q(self::CONTRIBUTION_TYPE),
                number_format($ee,    2, '.', ''),
                number_format($er,    2, '.', ''),
                number_format($total, 2, '.', ''),
            ]);
        }

        return implode("\r\n", $lines) . "\r\n";
    }

    // ── Helpers ────────────────────────────────────────────────────────────────

    /**
     * Split "Lastname, Firstname Middlename" → [lastName, restName].
     */
    private static function parseName(string $fullname): array
    {
        if (str_contains($fullname, ',')) {
            [$last, $rest] = explode(',', $fullname, 2);
            return [trim($last), trim($rest)];
        }
        return [$fullname, ''];
    }

    /**
     * Split "Firstname M." → [firstName, middleName].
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
