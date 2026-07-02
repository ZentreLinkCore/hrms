<?php

namespace App\Domain\Handlers\tk;

use App\Domain\Handlers\Handler;
use App\Models\Holiday;
use Illuminate\Support\Facades\DB;

class DeleteHolidayHandler extends Handler
{
    public static function execute($params = [])
    {
        $id = $params['id'];
        $cleanId = (int)str_replace('HOL-', '', $id);

        return DB::transaction(function () use ($cleanId) {
            $holiday = Holiday::findOrFail($cleanId);
            $holiday->delete();

            return [
                'success' => true
            ];
        });
    }
}
