<?php

namespace App\Imports;

use App\Models\OvertimeRate;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;

class OvertimeRateImport implements WithMultipleSheets, ToCollection, WithHeadingRow
{
    private $duplicates = [];
    private $validRows = [];
    private $existingCode;
    private $existingDescription;

    public function __construct() {
        $this->existingCode = OvertimeRate::pluck('code')->toArray();
        $this->existingDescription = OvertimeRate::pluck('desc')->toArray();
    }

    public function sheets(): array {
        return [
            0 => $this,
        ];
    }

    public function collection(Collection $rows) {
        $incomingOvertimeRates = [];

        foreach ($rows as $index => $row) {
            $rowData = $row->toArray();

            if (array_filter($rowData, function ($value) {
                return !is_null($value) && trim($value) !== '';
            }) === []) {
                continue;
            }

            $code = data_get($row, 'code', null);
            $description = data_get($row, 'description', null);
            $rate = data_get($row, 'rate', null);
            $transactionClass = data_get($row, 'transaction_class', null);
            $chartOfAccount = data_get($row, 'chart_of_account', null);
            
            $rowNumber = $index + 2;

            if (empty($code) && empty($description)) {
                continue;
            }

            // gamit ni para duplicate sa incoming upload
            foreach ($incomingOvertimeRates as $existingRow) {
                if ($existingRow['code'] === $code || 
                    $existingRow['desc'] === $description) {
                    $this->addDuplicate($rowNumber, $code, $description, "Duplicate found within uploaded file");
                    continue 2;
                }
            }
            
            // kani sa duplicate from database
            if (in_array($code, $this->existingCode)) {
                $this->addDuplicate($rowNumber, $code, $description, "Duplicate code found");
                continue;
            }

            if (in_array($description, $this->existingDescription)) {
                $this->addDuplicate($rowNumber, $code, $description, "Duplicate description found");
                continue;
            }

            $incomingOvertimeRates[] = [
                'code' => $code,
                'desc' => $description
            ];

            $this->validRows[] = [
                'code' => $code,
                'desc' => $description,
                'rate' => $rate,
                'idclass' => $transactionClass,
                'coaids' => $chartOfAccount,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
    }

    private function addDuplicate($rowNumber, $code, $description, $error) {
        $this->duplicates[] = [
            'row' => $rowNumber,
            'code' => $code,
            'desc' => $description,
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
