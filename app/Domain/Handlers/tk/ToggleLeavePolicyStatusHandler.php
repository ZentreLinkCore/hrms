<?php

namespace App\Domain\Handlers\tk;

use App\Domain\Handlers\Handler;
use App\Models\Leave;
use Illuminate\Support\Facades\DB;

class ToggleLeavePolicyStatusHandler extends Handler
{
    public static function execute($params = [])
    {
        $id = $params['id'];
        $cleanId = (int)str_replace('POL-', '', $id);

        return DB::transaction(function () use ($cleanId) {
            $leave = Leave::findOrFail($cleanId);
            $leave->active = $leave->active === 'Y' ? 'N' : 'Y';
            $leave->save();

            return [
                'success' => true,
                'data' => [
                    'id' => 'POL-' . str_pad($leave->id, 2, '0', STR_PAD_LEFT),
                    'db_id' => $leave->id,
                    'code' => $leave->alias,
                    'name' => $leave->type,
                    'credits' => (float)round($leave->hours / 8.0, 2),
                    'accrual' => $leave->accumulation === 'Yearly' ? 'Lump Sum' : ($leave->accumulation ?? 'Lump Sum'),
                    'paid' => (bool)$leave->paid,
                    'eligibility' => $leave->eligibility,
                    'attachment_threshold' => (int)$leave->attachment_threshold,
                    'status' => $leave->active === 'Y' ? 'Active' : 'Inactive',
                    'description' => $leave->description ?? '',
                ]
            ];
        });
    }
}
