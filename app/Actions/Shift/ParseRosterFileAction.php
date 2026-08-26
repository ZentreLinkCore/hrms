<?php

namespace App\Actions\Shift;

use App\Models\AccountDetailVW;
use App\Models\Shift;
use App\Models\AppLeave;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use ZipArchive;
use SimpleXMLElement;

class ParseRosterFileAction
{
    /**
     * Parse and validate an uploaded roster spreadsheet (CSV or XLSX)
     *
     * @param UploadedFile|null $file
     * @return array
     */
    public static function execute(?UploadedFile $file): array
    {
        if (!$file || !$file->isValid()) {
            throw new \Exception("Please provide a valid CSV or Excel file.");
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $filePath = $file->getRealPath();

        $rows = [];
        if (in_array($extension, ['csv', 'txt'])) {
            $rows = self::parseCsv($filePath);
        } elseif (in_array($extension, ['xlsx', 'xls'])) {
            $rows = self::parseXlsx($filePath);
        } else {
            // Try CSV first as fallback
            $rows = self::parseCsv($filePath);
        }

        if (empty($rows)) {
            throw new \Exception("The uploaded file contains no readable data rows.");
        }

        return self::validateRows($rows);
    }

    /**
     * Parse CSV file into rows
     */
    private static function parseCsv(string $filePath): array
    {
        $rows = [];
        if (($handle = fopen($filePath, 'r')) !== false) {
            // Detect delimiter (comma or semicolon)
            $firstLine = fgets($handle);
            rewind($handle);
            $delimiter = (substr_count($firstLine, ';') > substr_count($firstLine, ',')) ? ';' : ',';

            while (($data = fgetcsv($handle, 4096, $delimiter)) !== false) {
                // Filter out BOM or whitespace
                $cleanRow = array_map(function ($val) {
                    return trim(preg_replace('/[\x00-\x1F\x80-\xFF]/', '', (string)$val));
                }, $data);

                // Skip completely empty lines
                if (count(array_filter($cleanRow)) > 0) {
                    $rows[] = $cleanRow;
                }
            }
            fclose($handle);
        }
        return $rows;
    }

    /**
     * Parse XLSX file using native ZipArchive + SimpleXML
     */
    private static function parseXlsx(string $filePath): array
    {
        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            return self::parseCsv($filePath);
        }

        // 1. Read shared strings
        $sharedStrings = [];
        $stringsXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($stringsXml !== false) {
            $xml = new SimpleXMLElement($stringsXml);
            foreach ($xml->si as $si) {
                if (isset($si->t)) {
                    $sharedStrings[] = (string)$si->t;
                } elseif (isset($si->r)) {
                    $text = '';
                    foreach ($si->r as $r) {
                        $text .= (string)$r->t;
                    }
                    $sharedStrings[] = $text;
                } else {
                    $sharedStrings[] = '';
                }
            }
        }

        // 2. Read first worksheet
        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        if ($sheetXml === false) {
            // Try looking for any sheet
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $filename = $zip->getNameIndex($i);
                if (str_starts_with($filename, 'xl/worksheets/sheet') && str_ends_with($filename, '.xml')) {
                    $sheetXml = $zip->getFromName($filename);
                    break;
                }
            }
        }

        $zip->close();

        if ($sheetXml === false) {
            return [];
        }

        $xml = new SimpleXMLElement($sheetXml);
        $rows = [];

        foreach ($xml->sheetData->row as $row) {
            $rowData = [];
            $currentCol = 0;

            foreach ($row->c as $cell) {
                // Parse column index from cell reference e.g. "A1", "B1", "AA1"
                $ref = (string)$cell['r'];
                $colLetters = preg_replace('/[0-9]/', '', $ref);
                $colIndex = self::columnLetterToIndex($colLetters);

                // Fill gaps if empty cells were skipped by Excel
                while ($currentCol < $colIndex) {
                    $rowData[] = '';
                    $currentCol++;
                }

                $value = (string)$cell->v;
                $type = (string)$cell['t'];

                if ($type === 's') {
                    // Shared string lookup
                    $strIndex = (int)$value;
                    $cellValue = $sharedStrings[$strIndex] ?? '';
                } elseif ($type === 'inlineStr' && isset($cell->is->t)) {
                    $cellValue = (string)$cell->is->t;
                } else {
                    $cellValue = $value;
                }

                $rowData[] = trim($cellValue);
                $currentCol++;
            }

            if (count(array_filter($rowData)) > 0) {
                $rows[] = $rowData;
            }
        }

        return $rows;
    }

    /**
     * Convert Excel column letters (A, B, ..., Z, AA, AB) to 0-based index
     */
    private static function columnLetterToIndex(string $letters): int
    {
        $letters = strtoupper($letters);
        $len = strlen($letters);
        $index = 0;
        for ($i = 0; $i < $len; $i++) {
            $index = $index * 26 + (ord($letters[$i]) - ord('A') + 1);
        }
        return $index - 1;
    }

    /**
     * Validate raw rows against DB models and return formatted verification results
     */
    private static function validateRows(array $rawRows): array
    {
        if (count($rawRows) < 2) {
            throw new \Exception("The spreadsheet must contain at least a header row and one data row.");
        }

        // Header mapping
        $headerRow = array_shift($rawRows);
        $colMap = self::mapHeaders($headerRow);

        $parsedData = [];
        $seenEmployeeDates = [];

        // Preload valid shifts
        $shiftsList = Shift::all();
        $validShiftCodes = ['MORN', 'EVEN', 'NIGH', 'NGHT', 'REST', 'WFH', 'LEAV'];

        $rowNumber = 2; // Excel row numbering (row 1 is header)
        foreach ($rawRows as $row) {
            $empIdRaw = trim((string)($row[$colMap['emp_id']] ?? ''));
            $nameRaw = trim((string)($row[$colMap['name']] ?? ''));
            $dateRaw = trim((string)($row[$colMap['date']] ?? ''));
            $shiftCodeRaw = strtoupper(trim((string)($row[$colMap['shift_code']] ?? '')));
            $locationRaw = trim((string)($row[$colMap['location']] ?? 'Main Office'));
            $notesRaw = trim((string)($row[$colMap['notes']] ?? ''));

            if (empty($empIdRaw) && empty($dateRaw) && empty($shiftCodeRaw)) {
                $rowNumber++;
                continue;
            }

            $status = 'valid';
            $message = 'Valid row';

            // 1. Validate Date
            $normalizedDate = self::normalizeDate($dateRaw);
            if (!$normalizedDate) {
                $status = 'error';
                $message = "Invalid date format: '{$dateRaw}'. Must be YYYY-MM-DD.";
            }

            // 2. Validate Employee ID
            $employee = null;
            if ($status !== 'error') {
                $employee = AccountDetailVW::where('empid', $empIdRaw)
                    ->orWhere('id', $empIdRaw)
                    ->first();

                if (!$employee) {
                    $status = 'error';
                    $message = "Employee ID '{$empIdRaw}' does not exist in masterlist.";
                } else {
                    $nameRaw = $employee->fullname ?? $employee->name ?? $nameRaw;
                }
            }

            // 3. Validate Shift Code
            $matchedShift = null;
            if ($status !== 'error') {
                if (empty($shiftCodeRaw)) {
                    $status = 'error';
                    $message = "Shift Code is required.";
                } else {
                    $matchedShift = $shiftsList->first(function ($s) use ($shiftCodeRaw) {
                        return strtoupper($s->code ?? '') === $shiftCodeRaw ||
                            stripos($s->type ?? '', $shiftCodeRaw) !== false;
                    });

                    if (!$matchedShift && !in_array($shiftCodeRaw, $validShiftCodes)) {
                        $status = 'error';
                        $message = "Invalid Shift Code: '{$shiftCodeRaw}'.";
                    }
                }
            }

            // 4. Check for Approved Leave Overlap (Warning)
            if ($status === 'valid' && $employee && $normalizedDate) {
                $hasLeave = AppLeave::where('idacct', $employee->id)
                    ->where('date', $normalizedDate)
                    ->where('status', 1)
                    ->exists();

                if ($hasLeave) {
                    $status = 'warning';
                    $message = "Overlap: Employee already has approved leave on {$normalizedDate}.";
                }
            }

            // 5. Check for Duplicate entries in same sheet (Warning)
            if ($status === 'valid' && $employee && $normalizedDate) {
                $key = "{$employee->id}_{$normalizedDate}";
                if (isset($seenEmployeeDates[$key])) {
                    $status = 'warning';
                    $message = "Duplicate row: Multiple shift assignments for this employee on {$normalizedDate}.";
                }
                $seenEmployeeDates[$key] = true;
            }

            $shiftName = 'Assigned Shift';
            if ($shiftCodeRaw === 'REST') $shiftName = 'Rest Day';
            elseif ($shiftCodeRaw === 'WFH') $shiftName = 'Work From Home';
            elseif ($shiftCodeRaw === 'LEAV') $shiftName = 'On Leave';
            elseif ($matchedShift) $shiftName = $matchedShift->type;

            $parsedData[] = [
                'row' => $rowNumber,
                'empId' => $empIdRaw ?: '—',
                'name' => $nameRaw ?: '—',
                'date' => $normalizedDate ?: $dateRaw,
                'shiftCode' => $shiftCodeRaw ?: '—',
                'shiftName' => $shiftName,
                'location' => $locationRaw ?: 'Main Office',
                'notes' => $notesRaw,
                'status' => $status,
                'message' => $message,
            ];

            $rowNumber++;
        }

        $errorCount = collect($parsedData)->where('status', 'error')->count();
        $warningCount = collect($parsedData)->where('status', 'warning')->count();
        $successCount = collect($parsedData)->where('status', 'valid')->count();

        return [
            'success' => true,
            'data' => $parsedData,
            'summary' => [
                'totalRows' => count($parsedData),
                'successCount' => $successCount,
                'warningCount' => $warningCount,
                'errorCount' => $errorCount,
            ]
        ];
    }

    /**
     * Detect column indices based on header names
     */
    private static function mapHeaders(array $headers): array
    {
        $map = [
            'emp_id' => 0,
            'name' => 1,
            'date' => 2,
            'shift_code' => 3,
            'location' => 4,
            'notes' => 5,
        ];

        foreach ($headers as $index => $rawCol) {
            $col = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', (string)$rawCol));
            if (in_array($col, ['empid', 'employeeid', 'id', 'empidnumber', 'empno'])) {
                $map['emp_id'] = $index;
            } elseif (in_array($col, ['fullname', 'name', 'employeename', 'fullnames'])) {
                $map['name'] = $index;
            } elseif (in_array($col, ['date', 'scheduledate', 'rosterdate', 'day'])) {
                $map['date'] = $index;
            } elseif (in_array($col, ['shiftcode', 'shift', 'code', 'shifttype'])) {
                $map['shift_code'] = $index;
            } elseif (in_array($col, ['location', 'branch', 'site', 'worklocation'])) {
                $map['location'] = $index;
            } elseif (in_array($col, ['notes', 'remarks', 'comment', 'description'])) {
                $map['notes'] = $index;
            }
        }

        return $map;
    }

    /**
     * Normalize date string or Excel serial number to YYYY-MM-DD
     */
    private static function normalizeDate(string $rawDate): ?string
    {
        $rawDate = trim($rawDate);
        if (empty($rawDate)) return null;

        // If Excel serial number (e.g. 45465)
        if (is_numeric($rawDate) && (int)$rawDate > 30000 && (int)$rawDate < 60000) {
            $unixTime = ((int)$rawDate - 25569) * 86400;
            return gmdate('Y-m-d', $unixTime);
        }

        try {
            $parsed = Carbon::parse($rawDate);
            return $parsed->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }
}
