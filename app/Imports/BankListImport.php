<?php

namespace App\Imports;

use App\Models\BankSetup;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class BankListImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new BankSetup([
            'acronym' => $row['acronym'],
            'bank' => $row['bank'],
            'status' => 1,
        ]);
    }
}
