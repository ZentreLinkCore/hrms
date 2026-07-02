<?php

namespace App\Domain\Handlers\tk;

use App\Domain\Handlers\Handler;
use App\Models\Leave;
use Illuminate\Support\Facades\DB;
use Exception;

class SaveLeavePolicyHandler extends Handler
{
    public static function execute($params = [])
    {
        $id = $params['id'] ?? null;
        $code = strtoupper($params['code']);
        $name = $params['name'];
        $credits = (float)($params['credits'] ?? 0.0);
        $accrual = $params['accrual'] ?? 'Lump Sum';
        $paid = $params['paid'] ?? true;
        $eligibility = $params['eligibility'] ?? 'All';
        $attachmentThreshold = $params['attachment_threshold'] ?? 0;
        $description = $params['description'] ?? '';

        $hours = (int)($credits * 8);
        $accumulation = $accrual === 'Lump Sum' ? 'Yearly' : $accrual;

        return DB::transaction(function () use ($id, $code, $name, $hours, $accumulation, $paid, $eligibility, $attachmentThreshold, $description) {
            if ($id) {
                $cleanId = (int)str_replace('POL-', '', $id);
                $leave = Leave::findOrFail($cleanId);
            } else {
                // Check duplicate code
                $exists = Leave::where('alias', $code)->exists();
                if ($exists) {
                    throw new Exception("Leave code '{$code}' already exists.");
                }

                $leave = new Leave();
                $leave->active = 'Y';
                $leave->isconvertible = 'Y';
            }

            $leave->alias = $code;
            $leave->type = $name;
            $leave->hours = $hours;
            $leave->accumulation = $accumulation;
            $leave->paid = $paid;
            $leave->eligibility = $eligibility;
            $leave->attachment_threshold = $attachmentThreshold;
            $leave->description = $description;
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
