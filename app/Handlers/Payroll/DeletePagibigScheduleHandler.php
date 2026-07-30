<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Models\PagibigContributionTable;
use Illuminate\Support\Facades\DB;

class DeletePagibigScheduleHandler extends Handler
{
    public static function execute(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $rule = PagibigContributionTable::find($id);
            if ($rule) {
                return (bool) $rule->delete();
            }
            return false;
        });
    }
}
