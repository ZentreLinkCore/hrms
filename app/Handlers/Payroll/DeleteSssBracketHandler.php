<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Models\SssContributionTable;
use Illuminate\Support\Facades\DB;

class DeleteSssBracketHandler extends Handler
{
    public static function execute(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $bracket = SssContributionTable::findOrFail($id);
            return (bool) $bracket->delete();
        });
    }
}
