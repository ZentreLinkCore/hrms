<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Models\BirPeriodicTaxTable;
use Illuminate\Support\Facades\DB;

class DeleteBirPeriodicTaxBracketHandler extends Handler
{
    public static function execute($id): bool
    {
        return DB::transaction(function () use ($id) {
            $record = BirPeriodicTaxTable::findOrFail($id);
            return (bool) $record->delete();
        });
    }
}
