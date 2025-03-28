<?php

namespace App\Imports;

use App\Models\PayPeriod;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class PayPeriodImport implements WithMultipleSheets, ToCollection, WithHeadingRow
{
    private $duplicates = [];
    private $validRows = [];
    private $existingPeriodStart;
    private $existingPeriodEnd;
    private $existingPayDate;

    public function __construct() {
        $this->existingPeriodStart = PayPeriod::pluck('period_start')->toArray();
        $this->existingPeriodEnd = PayPeriod::pluck('period_end')->toArray();
        $this->existingPayDate = PayPeriod::pluck('paydate')->toArray();
    }
    public function sheets(): array {
        return [
            0 => $this,
        ];
    }

    public function collection(Collection $rows) {
        $incomingPeriods = [];

        foreach ($rows as $index => $row) {
            $rowData = $row->toArray();

            if (array_filter($rowData, function ($value) {
                return !is_null($value) && trim($value) !== '';
            }) === []) {
                continue;
            }

            $period = data_get($row, 'period', null);
            $periodStart = $this->parseDate($row, 'period_start');
            $periodEnd = $this->parseDate($row, 'period_end');
            $payDate = $this->parseDate($row, 'paydate');
            $monthEnd = $this->parseDate($row, 'month_end');
            $yearEnd = data_get($row, 'year_end', null);
            $contribution = data_get($row, 'contribution', null);
            $periodType = data_get($row, 'period_type', null);
            $daysNo = data_get($row, 'no_of_days', null);
            $headcounts = data_get($row, 'no_of_days', null);
            $gracePeriod = $this->parseDateTime($row, 'grace_period');
            
            $rowNumber = $index + 2;

            if (empty($period) && empty($periodStart) && empty($periodEnd) && empty($payDate)) {
                continue;
            }

            // gamit ni para duplicate sa incoming upload
            foreach ($incomingPeriods as $existingRow) {
                if ($existingRow['period_start'] === $periodStart || 
                    $existingRow['period_end'] === $periodEnd || 
                    $existingRow['paydate'] === $payDate) {
                    $this->addDuplicate($rowNumber, $periodStart, $periodEnd, $payDate, "Duplicate found within uploaded file");
                    continue 2;
                }
            }
            
            // kani sa duplicate from database
            if (in_array($periodStart, $this->existingPeriodStart)) {
                $this->addDuplicate($rowNumber, $periodStart, $periodEnd, $payDate, "Duplicate cut-off start found");
                continue;
            }

            if (in_array($periodEnd, $this->existingPeriodEnd)) {
                $this->addDuplicate($rowNumber, $periodStart, $periodEnd, $payDate, "Duplicate cut-off end found");
                continue;
            }

            if (in_array($payDate, $this->existingPayDate)) {
                $this->addDuplicate($rowNumber, $periodStart, $periodEnd, $payDate, "Duplicate pay date found");
                continue;
            }

            $incomingPeriods[] = [
                'period_start' => $periodStart,
                'period_end' => $periodEnd,
                'paydate' => $payDate
            ];

            $this->validRows[] = [
                'period' => $period,
                'period_start' => $periodStart,
                'period_end' => $periodEnd,
                'paydate' => $payDate,
                'month_end' => $monthEnd,
                'year_end' => $yearEnd,
                'hascontri' => $contribution,
                'period_type' => $periodType,
                'daysno' => $daysNo,
                'headno' => $headcounts,
                'grace_hour' => $gracePeriod,
            ];
        }
    }

    private function parseDate($row, $key, $format = 'Y-m-d') {
        $value = data_get($row, $key, null);
        return is_numeric($value) ? Date::excelToDateTimeObject($value)->format($format) : trim($value);
    }

    private function parseDateTime($row, $key, $format = 'Y-m-d H:i:s') {
        $value = data_get($row, $key, null);
    
        if (is_null($value) || trim($value) === '') {
            return null;
        }
    
        if (is_numeric($value)) {
            return Date::excelToDateTimeObject($value)->format($format);
        }
    
        $timestamp = strtotime(trim($value));
        return $timestamp ? date($format, $timestamp) : null;
    }

    private function addDuplicate($rowNumber, $periodStart, $periodEnd, $payDate, $error) {
        $this->duplicates[] = [
            'row' => $rowNumber,
            'period_start' => $periodStart,
            'period_end' => $periodEnd,
            'paydate' => $payDate,
            'error' => "$error in row $rowNumber",
        ];
    }
    public function hasDuplicates() {
        return !empty($this->duplicates);
    }

    public function getDuplicateEntries() {
        return $this->duplicates;
    }

    public function getValidRows() {
        return $this->validRows;
    }
}
