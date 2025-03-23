<?php

namespace App\Imports;

use App\Models\BankSetup;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;

class BankListImport implements ToCollection, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */

    private $duplicates = [];
    private $validRows = [];
    private $existingAcronyms;

    public function __construct()
    {
        $this->existingAcronyms = BankSetup::pluck('acronym')->toArray();
    }

    public function collection(Collection $rows){
        foreach ($rows as $index => $row) {
            $acronym = trim($row['acronym']);
            $bankName = trim($row['bank']);
            $rowNumber = $index + 2;

            if (in_array($acronym, $this->existingAcronyms)) {
                $this->duplicates[] = [
                    'row' => $rowNumber,
                    'acronym' => $acronym,
                    'bank_name' => $bankName,
                    'error' => "Duplicate entry on row $rowNumber",
                ];
            } else {
                $this->validRows[] = [
                    'acronym' => $acronym,
                    'bank' => $bankName,
                    'period' => $row['period'],
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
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
