<?php

namespace App\Domain\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class GenericImport implements ToCollection, WithMultipleSheets, WithHeadingRow
{
    /**
    * @param Collection $collection
    */

    private $validator;
    private $duplicates = [];
    private $validRows = [];

    public function __construct(callable $validator) {
        $this->validator = $validator;
    }

    public function sheets(): array {
        return [0 => $this];
    }

    public function collection(Collection $rows) {
        call_user_func($this->validator, $rows, $this);
    }

    public function addDuplicate($rowNumber, $data, $error) {
        $this->duplicates[] = [
            'row' => $rowNumber,
            'data' => $data,
            'error' => "$error in row $rowNumber",
        ];
    }

    public function addValidRow($row) {
        $this->validRows[] = $row;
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
