<?php

namespace App\Handlers\Shift;

use App\Handlers\Handler;
use App\Models\Shift;
use App\Models\AccountJob;
use Illuminate\Support\Facades\DB;

class DeleteShiftHandler extends Handler
{
    public static function execute($params = [])
    {
        $id = $params['id'] ?? null;
        if (!$id) {
            throw new \Exception('Shift ID is required.');
        }

        $cleanId = (int)str_replace('SH-', '', $id);
        $replacementShiftId = $params['replacementShiftId'] ?? null;

        return DB::transaction(function () use ($cleanId, $replacementShiftId) {
            $shift = Shift::findOrFail($cleanId);

            // Check how many employees are currently assigned to this shift template in accountjob
            $linkedCount = AccountJob::where('wshift', $cleanId)->count();

            if ($linkedCount > 0) {
                // If linked and no replacement shift provided yet, require reassignment selection
                if (!$replacementShiftId) {
                    return [
                        'success' => false,
                        'requires_reassignment' => true,
                        'linked_count' => $linkedCount,
                        'shift_name' => $shift->type ?? $shift->code,
                        'message' => "This shift template is assigned to {$linkedCount} employee(s). Please select a replacement shift to reassign affected employees."
                    ];
                }

                // If replacement shift is provided, reassign all affected employees to the new shift
                $cleanReplacementId = (int)str_replace('SH-', '', $replacementShiftId);
                if ($cleanReplacementId === $cleanId) {
                    throw new \Exception('Replacement shift cannot be the same shift being deleted.');
                }

                AccountJob::where('wshift', $cleanId)->update(['wshift' => $cleanReplacementId]);
            }

            // Delete the shift template cleanly
            $shift->delete();

            return [
                'success' => true,
                'reassigned_count' => $linkedCount,
                'message' => $linkedCount > 0
                    ? "Reassigned {$linkedCount} employee(s) to the new shift and deleted the template."
                    : "Shift template deleted successfully."
            ];
        });
    }
}
