<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Models\BirTaxTable;
use Illuminate\Support\Facades\DB;

class DeleteBirTaxBracketHandler extends Handler
{
    public static function execute($id): bool
    {
        return DB::transaction(function () use ($id) {
            $record = BirTaxTable::findOrFail($id);
            return (bool) $record->delete();
        });
    }
}
