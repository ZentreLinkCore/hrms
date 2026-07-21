<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Queries\Payroll\GetBir2316CertificateQuery;
use setasign\Fpdi\Fpdi;

class GenerateBir2316PdfHandler extends Handler
{
    /**
     * Generate a real, vector, filing-quality BIR Form 2316 PDF for one employee/year.
     *
     * Uses FPDI to import the actual official BIR PDF template (page 1) as a background,
     * then FPDF draws the computed certificate data on top at exact coordinates.
     *
     * Coordinate system: every field below was calibrated visually (by a human) against
     * `public/assets/images/bir_2316_p1.png` — an 884 (w) × 1249 (h) px raster of this same
     * template — while building the prior Vue overlay component. Each field's position is
     * expressed as a PERCENTAGE of that 884×1249 reference box (top/left/right/width), which
     * is applied independently per-axis against the real imported PDF page's width/height
     * (in mm, as reported by Fpdi::getTemplateSize()) — i.e. topPct% of the reference image's
     * height == topPct% of the real page's height, and leftPct%/rightPct% of the reference
     * image's width == leftPct%/rightPct% of the real page's width. This lets us reuse the
     * exact calibrated percentages without re-measuring anything.
     *
     * @param array $params { empid: string, year?: int }
     * @throws \Exception bubbled up from GetBir2316CertificateQuery when employee/year not found
     */
    public static function execute($params = [])
    {
        $data = GetBir2316CertificateQuery::execute($params);

        return self::renderFromData($data);
    }

    /**
     * Renders the PDF from an already-fetched Bir2316Certificate-shaped array. Split out from
     * execute() so the rendering/coordinate logic can be exercised directly (e.g. with synthetic
     * fixture data covering every field) without needing a real DB row for every scenario.
     */
    public static function renderFromData(array $data): string
    {
        $templatePath = public_path('assets/images/bir_2316_form.pdf');

        $pdf = new Fpdi();
        $pdf->setSourceFile($templatePath);
        $tplId = $pdf->importPage(1);
        $size  = $pdf->getTemplateSize($tplId);

        $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
        $pdf->useTemplate($tplId);

        $pdf->SetMargins(0, 0, 0);
        $pdf->SetAutoPageBreak(false);
        $pdf->SetTextColor(15, 41, 74); // dark navy ink — matches the retired Vue overlay's #0f294a

        $pageW = (float) $size['width'];
        $pageH = (float) $size['height'];

        // ---- geometry / drawing helpers (percentages of the 884×1249 reference box) ----

        /**
         * Shrink-to-fit, then hard-truncate, a string so it never overflows $maxWidth — the
         * calibrated boxes are narrow and some real data (e.g. long employer addresses) is
         * longer than the box can hold at the base font size. FPDF's Cell() does not clip like
         * the retired Vue overlay's CSS `overflow: hidden; white-space: nowrap` did, so without
         * this the text would visibly bleed into the next field.
         */
        $fitText = function (string $text, float $maxWidth, string $family, string $style, float $baseSize) use ($pdf): array {
            $size = $baseSize;
            $pdf->SetFont($family, $style, $size);
            while ($size > 5.5 && $pdf->GetStringWidth($text) > $maxWidth) {
                $size -= 0.5;
                $pdf->SetFont($family, $style, $size);
            }
            while ($text !== '' && $pdf->GetStringWidth($text) > $maxWidth) {
                $text = mb_substr($text, 0, -1);
            }
            return [$text, $size];
        };

        /**
         * Draw a left-aligned text field. Positioned via either $leftPct (left edge of the
         * box, leftPct% from the page's left edge) or $rightPct (right edge of the box,
         * rightPct% from the page's right edge) — mirrors the Vue FieldOverlay's CSS
         * left/right positioning.
         */
        $drawField = function (
            float $topPct,
            ?float $leftPct,
            ?float $rightPct,
            float $widthPct,
            float $heightPct,
            ?string $value,
            bool $bold = false
        ) use ($pdf, $pageW, $pageH, $fitText) {
            $value = trim((string) ($value ?? ''));
            if ($value === '') {
                return;
            }

            $w = ($widthPct / 100) * $pageW;
            $h = ($heightPct / 100) * $pageH;
            $x = $leftPct !== null
                ? ($leftPct / 100) * $pageW
                : $pageW - (($rightPct + $widthPct) / 100) * $pageW;
            $y = ($topPct / 100) * $pageH;

            // Leave a hair of internal padding, same spirit as the overlay's 4px cell padding.
            $padding = 0.8;
            [$value, $size] = $fitText($value, $w - $padding * 2, 'Helvetica', $bold ? 'B' : '', 7.5);

            $pdf->SetFont('Helvetica', $bold ? 'B' : '', $size);
            $pdf->SetXY($x + $padding, $y);
            $pdf->Cell($w - $padding, $h, $value, 0, 0, 'L');
        };

        // Precisely measured (see scratch_pdf_convert/detect_ticks.js against a high-res render
        // of the blank template, scratch_pdf_convert/render_blank_template_hires.js) per-digit
        // cell-center x-percentages for the TIN row's tick marks: 3 groups of 3 digits (TIN)
        // + 1 group of 5 digits (branch code — the template provides 5 cells there, not 4).
        // Identical across all three TIN fields (items 3, 12, 16) — verified by re-measuring
        // both the employee and present-employer TIN rows and finding pixel-identical
        // x-positions.
        $tinGroupCellCentersXPct = [
            [14.988, 17.070, 19.177],
            [23.099, 25.206, 27.312],
            [31.259, 33.365, 35.472],
            [39.541, 41.865, 44.286, 46.707, 48.958],
        ];

        /**
         * Draw a fixed run of characters into precomputed per-digit cell centers. Several of
         * the template's boxes (Year, Date of Birth, TIN) are NOT plain blank boxes — they have
         * pre-printed tick marks physically dividing the box into individual character cells
         * (sometimes grouped, e.g. MM|DD|YYYY, with thicker divider lines between groups).
         * Drawing the whole value as one left-padded string (like $drawField) makes digits
         * collide with or drift off-register from those tick marks. Instead this places exactly
         * one character centered in each cell, using x-positions that were precisely measured
         * against a high-res render of the blank template (see scratch_pdf_convert/detect_ticks.js
         * and render_blank_template_hires.js) rather than eyeballed/evenly-divided.
         *
         * @param array<float> $cellCentersXPct one x-percentage (of page width) per cell, left
         *                                       to right. $chars longer than this is truncated;
         *                                       shorter leaves the trailing cells blank.
         */
        $drawDigitCells = function (
            float $topPct,
            float $heightPct,
            array $cellCentersXPct,
            string $chars,
            string $family = 'Courier',
            float $size = 8
        ) use ($pdf, $pageW, $pageH) {
            $chars = trim($chars);
            if ($chars === '') {
                return;
            }

            $y     = ($topPct / 100) * $pageH;
            $h     = ($heightPct / 100) * $pageH;
            $cellW = 4.2; // mm — narrower than the ~4.5-6mm gap between any measured cell
                          // centers on this template, wide enough to center one Courier digit
                          // without it bleeding into the neighboring cell.

            $pdf->SetFont($family, '', $size);
            $len = min(strlen($chars), count($cellCentersXPct));
            for ($i = 0; $i < $len; $i++) {
                $cx = ($cellCentersXPct[$i] / 100) * $pageW;
                $pdf->SetXY($cx - $cellW / 2, $y);
                $pdf->Cell($cellW, $h, $chars[$i], 0, 0, 'C');
            }
        };

        /**
         * Draw a TIN (or employer TIN/branch-code) number into the form's segmented TIN row.
         * The template pre-prints its own gray "-" separator cells and per-digit tick marks —
         * splits the raw "000-000-000" value on "-" and feeds each digit group into that
         * group's own precisely-measured cell centers via $drawDigitCells. Every TIN row on
         * this template (items 3, 12, 16) shares the exact same x-layout (verified by
         * measuring both the employee TIN row and the present-employer TIN row and finding
         * pixel-identical tick positions), so $tinGroupCellCentersXPct is reused for all three,
         * only $topPct/$heightPct differ per row. Groups beyond the 4 the template provides for
         * (3×3-digit + 1×5-digit) are ignored; fewer groups (e.g. a plain 9-digit TIN with no
         * branch code) simply leave the trailing group's cells blank.
         */
        $drawTin = function (
            float $topPct,
            float $heightPct,
            ?string $rawTin
        ) use ($drawDigitCells, $tinGroupCellCentersXPct) {
            $rawTin = trim((string) ($rawTin ?? ''));
            if ($rawTin === '') {
                return;
            }

            $groups = array_values(array_filter(explode('-', $rawTin), fn($g) => $g !== ''));
            foreach ($groups as $i => $group) {
                if (!isset($tinGroupCellCentersXPct[$i])) {
                    break;
                }
                $drawDigitCells($topPct, $heightPct, $tinGroupCellCentersXPct[$i], $group);
            }
        };

        /**
         * Draw a right-aligned currency amount. Blank when the value is 0/null/negative —
         * matches the retired Vue AmountOverlay's `(p.value ?? 0) > 0 ? formatCurrency(...) : ''`.
         * No currency symbol is printed — the official template's amount boxes are plain
         * (no pre-printed ₱), and FPDF's built-in Helvetica/Courier core fonts can't render
         * the ₱ (U+20B1) glyph without a custom Unicode TTF font.
         */
        $drawAmount = function (
            float $topPct,
            ?float $leftPct,
            ?float $rightPct,
            float $widthPct,
            $value,
            bool $bold = false
        ) use ($pdf, $pageW, $pageH, $fitText) {
            $value = (float) ($value ?? 0);
            if ($value <= 0) {
                return;
            }

            $w = ($widthPct / 100) * $pageW;
            $h = 1.7 / 100 * $pageH; // fixed row height, matches AmountOverlay's fixed 1.7% height
            $x = $leftPct !== null
                ? ($leftPct / 100) * $pageW
                : $pageW - (($rightPct + $widthPct) / 100) * $pageW;
            $y = (($topPct - 0.70) / 100) * $pageH;

            $text = number_format($value, 2);
            [$text, $size] = $fitText($text, $w - 1.6, 'Helvetica', $bold ? 'B' : '', 7.5);

            $pdf->SetFont('Helvetica', $bold ? 'B' : '', $size);
            $pdf->SetXY($x, $y);
            $pdf->Cell($w, $h, $text, 0, 0, 'R');
        };

        /**
         * Draw a ZIP code into its 4-digit-cell box (6A/6C/14A/18A all share this exact x-layout —
         * measured once against the blank template, reused at each field's own row position, same
         * pattern as $drawTin reusing one x-layout across items 3/12/16). Source data isn't always
         * a clean PH 4-digit code (seen in the wild: US-style ZIP+4 like "65724-8291") — strip
         * non-digits and hard-cap to 4 so garbage input can't spill past what the box can hold.
         */
        $zipCellCentersXPct = [43.653, 45.664, 47.771, 49.976];
        $drawZip = function (float $topPct, float $heightPct, ?string $rawZip) use ($pdf, $drawDigitCells, $zipCellCentersXPct) {
            $digits = substr(preg_replace('/\D/', '', $rawZip ?? ''), 0, 4);
            $drawDigitCells($topPct, $heightPct, $zipCellCentersXPct, $digits);
        };

        $employer = $data['employer'];
        $employee = $data['employee'];
        $prev     = $data['previous_employer'];

        // ---- Field 1: Calendar Year ---- (4 equal digit cells, no separators)
        $drawDigitCells(9.872, 1.724, [21.695, 24.576, 27.531, 30.485], (string) $data['year']);

        // ---- Field 2: For the Period From (MM/DD) To (MM/DD) ----
        $sdateStr = !empty($data['sdate']) ? date('md', strtotime($data['sdate'])) : '0101';
        $edateStr = !empty($data['edate']) ? date('md', strtotime($data['edate'])) : '1231';
        $drawDigitCells(9.872, 1.724, [64.500, 67.000, 70.500, 73.000], $sdateStr);
        $drawDigitCells(9.872, 1.724, [85.500, 88.000, 91.500, 94.000], $edateStr);

        // ---- Part I — Employee Information ----
        $drawTin(13.85, 1.15, $employee['tin_no'] ?? '');
        $drawField(16.0, 8.5, null, 32.5, 1.7, $employee['fullname'] ?? '', true);
        $drawField(19.0, 8.5, null, 32.5, 1.7, $employee['address'] ?? '');
        $drawZip(19.0, 1.7, $employee['zip_code'] ?? null); // 6A ZIP Code
        $drawField(22.0, 8.5, null, 32.5, 1.7, $employee['address'] ?? ''); // 6B Local Home Address (same source as 6)
        $drawZip(22.0, 1.7, $employee['zip_code'] ?? null); // 6C ZIP Code (same source as 6A)
        // Field 7: Date of Birth — one box divided into 3 groups by thicker divider lines:
        // MM (2 cells) | DD (2 cells) | YYYY (4 cells); the divider lines ARE the "/" separator,
        // so we feed 8 raw digits (no slashes) into the 8 measured cell centers below.
        $drawDigitCells(
            27.055,
            1.594,
            [8.499, 10.581, 12.736, 14.795, 16.756, 18.837, 20.992, 23.051],
            self::formatDateDigitsBIR($employee['bdate'] ?? null)
        );

        // Field 8: Contact Number — 10 equal digit cells, no separators (measured the same way
        // as Year/DOB/TIN against the blank template). A full 11-digit PH mobile number
        // ("09XXXXXXXXX") is one digit too long — dropping the leading trunk prefix "0" (as one
        // normally does when writing the number as +63 9XX XXX XXXX) fits it exactly with no
        // data loss, instead of a flat right-truncation dropping a real digit.
        $contactDigits = preg_replace('/\D/', '', $employee['contact_number'] ?? '');
        if (str_starts_with($contactDigits, '639')) {
            $contactDigits = '0' . substr($contactDigits, 2);
        } elseif (strlen($contactDigits) === 10 && str_starts_with($contactDigits, '9')) {
            $contactDigits = '0' . $contactDigits;
        }
        $drawDigitCells(
            27.250,
            1.594,
            [28.350, 30.451, 32.558, 34.690, 36.918, 39.002, 40.989, 43.048, 45.082, 47.214, 49.492],
            $contactDigits
        );

        // ---- Part II — Present Employer ----
        $drawTin(36.2, 1.7, $employer['idbir'] ?? '');
        $drawField(38.85, 8.5, null, 32.5, 1.15, $employer['employername'] ?? '', true);
        $drawField(42.05, 8.6, null, 27.1, 1.55, self::formatEmployerAddress($employer));
        $drawZip(42.05, 1.55, $employer['addr_code'] ?? null);

        // ---- Part III — Previous Employer (conditional — substituted filing) ----
        if ($prev) {
            $drawTin(46.2, 1.7, $prev['prev_tin'] ?? '');
            $drawField(48.85, 8.5, null, 32.5, 1.15, $prev['prev_employername'] ?? '');
            $drawField(52.05, 8.6, null, 27.1, 1.55, $prev['prev_regaddr'] ?? '');
            $drawZip(52.05, 1.55, $prev['prev_code'] ?? null);
        }

        // ---- Part IV-A — Non-Taxable/Exempt Compensation Income (right column) ----
        $drawAmount(26.375, null, 8.7, 16, $data['max90k']);              // Item 34: 13th Month & Other Benefits (Exempt, max 90k)
        $drawAmount(28.417, null, 8.7, 16, $data['deminimis']);           // Item 35: De Minimis Benefits
        $drawAmount(30.500, null, 8.7, 16, $data['gov_contri']);          // Item 36: SSS, GSIS, PHIC & Pag-IBIG Contributions
        $drawAmount(32.542, null, 8.7, 16, $data['nontaxsof']);            // Item 37: Salaries and Other Forms of Compensation (Exempt)
        $drawAmount(34.625, null, 8.7, 16, $data['nontaxincome'], true);  // Item 38: Total Non-Taxable/Exempt Compensation Income

        // ---- Part IV-B — Taxable Compensation Income (right column) ----
        $drawAmount(38.625, null, 8.7, 16, $data['taxbasicsalary']);       // Item 39: Basic Salary (Taxable Regular)
        $drawAmount(60.750, null, 8.7, 16, $data['excess90k']);             // Item 48: Taxable 13th Month Benefits (Excess over 90k)
        $drawAmount(64.917, null, 8.7, 16, $data['taxsof']);                // Item 50: Overtime Pay / Other Taxable Compensation
        $drawAmount(72.083, null, 8.7, 16, $data['totaltaxcompincome'], true); // Item 52: Total Taxable Compensation Income

        // ---- Part IV Summary (left column of the right panel) ----
        $prevTaxIncome = $prev['prev_taxincome'] ?? 0;
        $prevWtax      = $prev['prev_wtax'] ?? 0;

        $grossCompensationPresent = round(($data['nontaxincome'] ?? 0) + ($data['totaltaxcompincome'] ?? 0), 2);
        $drawAmount(55.500, 34.7, null, 14.6, $grossCompensationPresent);                 // 19: Gross Compensation Income (Sum of Items 38 and 52)
        $drawAmount(57.583, 34.7, null, 14.6, $data['nontaxincome']);                     // 20: Total Non-Taxable
        $drawAmount(59.667, 34.7, null, 14.6, $data['totaltaxcompincome'], true);         // 21: Taxable Compensation Present Employer (From Item 52)
        $drawAmount(61.750, 34.7, null, 14.6, $prevTaxIncome);                            // 22: Taxable Compensation Previous Employer
        $drawAmount(63.792, 34.7, null, 14.6, $data['totaltaxcompincome'] + $prevTaxIncome, true); // 23: Gross Taxable Compensation Income (Item 21 + 22)
        $drawAmount(65.833, 34.7, null, 14.6, $data['tax_due'], true);                    // 24: Tax Due
        $totalTaxesWithheldAdjusted = $data['wtax'] + $prevWtax;

        $drawAmount(67.917, 34.7, null, 14.6, $data['wtax']);                              // 25A: Present Employer Tax Withheld
        $drawAmount(70.042, 34.7, null, 14.6, $prevWtax);                                 // 25B: Previous Employer Tax Withheld
        $drawAmount(72.167, 34.7, null, 14.6, $totalTaxesWithheldAdjusted, true);         // 26: Total Tax Withheld
        $drawAmount(76.333, 34.7, null, 14.6, $totalTaxesWithheldAdjusted, true);         // 28: Total Taxes Withheld

        return $pdf->Output('S');
    }

    /**
     * Returns the date as 8 raw digits in MMDDYYYY order (no separators) for the Date of Birth
     * box's 3 tick-marked cell groups — the template's own thicker divider lines between the
     * MM/DD/YYYY groups act as the "/" separator, so no literal "/" characters are drawn.
     */
    private static function formatDateDigitsBIR(?string $dateStr): string
    {
        if (empty($dateStr)) {
            return '';
        }
        try {
            $d = new \DateTime($dateStr);
            return $d->format('mdY');
        } catch (\Exception $e) {
            return preg_replace('/\D/', '', $dateStr) ?? '';
        }
    }

    private static function formatEmployerAddress(array $employer): string
    {
        return implode(', ', array_filter([
            $employer['addr_bldg'] ?? null,
            $employer['addr_street'] ?? null,
            $employer['addr_brgy'] ?? null,
            $employer['addr_city'] ?? null,
            $employer['addr_prov'] ?? null,
        ]));
    }
}
