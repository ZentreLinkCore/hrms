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

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $acronym = trim($row['acronym']);

            if (BankSetup::where('acronym', $acronym)->exists()) {
                $this->duplicates[] = $acronym;
            } else {
                $this->validRows[] = [
                    'acronym' => $acronym,
                    'bank' => $row['bank'],
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }
    }

    public function hasDuplicates()
    {
        return !empty($this->duplicates);
    }

    public function getDuplicateAcronyms()
    {
        return $this->duplicates;
    }

    public function getValidRows()
    {
        return $this->validRows;
    }
}
