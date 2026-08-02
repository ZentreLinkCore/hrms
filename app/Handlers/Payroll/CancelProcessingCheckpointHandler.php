<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Models\ProcessingCheckpoint;
use Illuminate\Support\Facades\DB;

class CancelProcessingCheckpointHandler extends Handler
{
    /**
     * Cancel an active processing checkpoint so user can start fresh.
     *
     * @param array $params
     * @return bool
     */
    public static function execute($params = [])
    {
        $scopeKey = $params['scope_key'] ?? null;
        if (empty($scopeKey)) {
            return false;
        }

        return DB::transaction(function () use ($scopeKey, $params) {
            $query = ProcessingCheckpoint::where('scope_key', $scopeKey)
                ->whereIn('status', ['in_progress', 'interrupted']);

            if (!empty($params['task_type'])) {
                $query->where('task_type', $params['task_type']);
            }

            $query->update([
                'status' => 'cancelled',
                'updated_at' => now(),
            ]);

            return true;
        });
    }
}
