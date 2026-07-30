<?php

namespace App\Actions\Payroll;

use App\Actions\Action;

/**
 * GenerateSssRemittanceFileAction
 *
 * Formats the SSS R-3 Monthly Collection List Electronic Media File.
 * Output: comma-delimited text content (.csv / .txt) ready for SSS employer portal upload.
 *
 * File structure:
 *   Header record  — employer info, reporting period
 *   Detail records — one row per employee with SSS no., name, MSC, EE, ER, EC, WISP EE, WISP ER
 *   Trailer record — column totals
 */
class GenerateSssRemittanceFileAction extends Action
{
    /**
     * Execute SSS R-3 file generation.
     *
     * @param  array  $data  Must contain 'company' (array) and 'employees' (array of formatted rows)
     *                        and 'period' (array with year, month keys).
     * @return string  Raw file content string
     */
    public static function execute($data = [])
    {
        $company   = $data['company']   ?? [];
        $employees = $data['employees'] ?? [];
        $year      = (int) ($data['year']  ?? now()->year);
        $month     = (int) ($data['month'] ?? now()->month);

        $periodLabel = sprintf('%02d/%04d', $month, $year);
        $employerNo  = $company['sss_employer_no'] ?? '';
        $employerName = strtoupper($company['name'] ?? '');

        $lines = [];

        // ── Header Record ──────────────────────────────────────────────────────
        $lines[] = implode(',', [
            'H',                                // Record type: Header
            self::q($employerNo),               // SSS Employer Number
            self::q($employerName),             // Employer / Company Name
            self::q($periodLabel),              // Reporting Period (MM/YYYY)
            self::q(now()->format('Y-m-d')),    // File generation date
        ]);

        // ── Detail Records ─────────────────────────────────────────────────────
        $totalEe     = 0.00;
        $totalEr     = 0.00;
        $totalEc     = 0.00;
        $totalWispEe = 0.00;
        $totalWispEr = 0.00;
        $totalTotal  = 0.00;
        $detailCount = 0;

        foreach ($employees as $emp) {
            $sss       = $emp['sss'] ?? [];
            $sssNo     = $emp['gov_ids']['sss_no'] ?? '';
            $fullname  = strtoupper($emp['fullname'] ?? '');

            $msc     = (float) ($sss['msc']     ?? 0);
            $ee      = (float) ($sss['ee']      ?? 0);
            $er      = (float) ($sss['er']      ?? 0);
            $ec      = (float) ($sss['ec']      ?? 0);
            $wispEe  = (float) ($sss['wisp_ee'] ?? 0);
            $wispEr  = (float) ($sss['wisp_er'] ?? 0);
            $total   = round($ee + $er + $ec + $wispEe + $wispEr, 2);

            $lines[] = implode(',', [
                'D',                        // Record type: Detail
                self::q($sssNo),            // SSS Number
                self::q($fullname),         // Employee Name
                number_format($msc,   2, '.', ''),
                number_format($ee,    2, '.', ''),
                number_format($er,    2, '.', ''),
                number_format($ec,    2, '.', ''),
                number_format($wispEe,2, '.', ''),
                number_format($wispEr,2, '.', ''),
                number_format($total, 2, '.', ''),
                ($emp['missing_id_warning'] ?? false) ? '1' : '0',  // Warning flag
            ]);

            $totalEe     += $ee;
            $totalEr     += $er;
            $totalEc     += $ec;
            $totalWispEe += $wispEe;
            $totalWispEr += $wispEr;
            $totalTotal  += $total;
            $detailCount++;
        }

        // ── Trailer Record ──────────────────────────────────────────────────────
        $lines[] = implode(',', [
            'T',                                                          // Record type: Trailer
            $detailCount,                                                 // Total employee count
            number_format(round($totalEe,     2), 2, '.', ''),
            number_format(round($totalEr,     2), 2, '.', ''),
            number_format(round($totalEc,     2), 2, '.', ''),
            number_format(round($totalWispEe, 2), 2, '.', ''),
            number_format(round($totalWispEr, 2), 2, '.', ''),
            number_format(round($totalTotal,  2), 2, '.', ''),
        ]);

        return implode("\r\n", $lines) . "\r\n";
    }

    /**
     * Quote a field value for CSV output.
     */
    private static function q(string $value): string
    {
        $escaped = str_replace('"', '""', $value);
        return '"' . $escaped . '"';
    }
}
