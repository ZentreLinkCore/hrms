<?php

namespace App\Domain\Handlers\tk;

use App\Domain\Handlers\Handler;
use App\Models\Leave;
use Illuminate\Support\Facades\DB;

class DeleteLeavePolicyHandler extends Handler
{
    public static function execute($params = [])
    {
        $id = $params['id'];
        $cleanId = (int)str_replace('POL-', '', $id);

        return DB::transaction(function () use ($cleanId) {
            $leave = Leave::findOrFail($cleanId);
            $leave->delete();

            return [
                'success' => true
            ];
        });
    }
}
