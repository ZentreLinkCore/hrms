<?php

namespace App\Imports;

use App\Models\PayGroup;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;

class PayGroupImport implements ToCollection, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    
    private $duplicates = [];
    private $validRows = [];
    private $existingCode;
    private $existingGroups;

    public function __construct() {
        $this->existingCode = PayGroup::pluck('code')->toArray();
        $this->existingGroups = PayGroup::pluck('group')->toArray();
    }

    public function collection(Collection $rows){
        foreach ($rows as $index => $row) {
            $code = trim($row['code']);
            $payGroup = trim($row['pay_group']);
            $rowNumber = $index + 2;

            if (in_array($code, $this->existingCode)) {
                $this->duplicates[] = [
                    'row' => $rowNumber,
                    'code' => $code,
                    'group' => $payGroup,
                    'error' => "Duplicate code found in row $rowNumber",
                ];
                continue;
            }

            if (in_array($payGroup, $this->existingGroups)) {
                $this->duplicates[] = [
                    'row' => $rowNumber,
                    'code' => $code,
                    'group' => $payGroup,
                    'error' => "Duplicate pay group found in row $rowNumber",
                ];
                continue;
            }

            $this->validRows[] = [
                'code' => $code,
                'group' => $payGroup,
                'period' => $row['processing_type'],
                'flags' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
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
