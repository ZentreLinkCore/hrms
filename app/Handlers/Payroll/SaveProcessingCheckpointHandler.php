<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Models\ProcessingCheckpoint;
use Exception;
use Illuminate\Support\Facades\DB;

class SaveProcessingCheckpointHandler extends Handler
{
    /**
     * Save or update processing checkpoint after a batch chunk completes.
     *
     * @param array $params
     * @return ProcessingCheckpoint
     * @throws Exception
     */
    public static function execute($params = [])
    {
        $scopeKey = $params['scope_key'] ?? null;
        if (empty($scopeKey)) {
            throw new Exception("Field 'scope_key' is required for checkpoint saving.");
        }

        return DB::transaction(function () use ($params, $scopeKey) {
            $checkpoint = ProcessingCheckpoint::where('scope_key', $scopeKey)
                ->whereIn('status', ['in_progress', 'interrupted'])
                ->orderBy('id', 'desc')
                ->first();

            $idacct         = $params['idacct'] ?? ($checkpoint ? $checkpoint->idacct : null);
            $taskType       = $params['task_type'] ?? ($checkpoint ? $checkpoint->task_type : 'payroll_regular_cycle');
            $totalRecords   = (int)($params['total_records'] ?? ($checkpoint ? $checkpoint->total_records : 0));
            $completedIds   = $params['completed_ids'] ?? ($checkpoint ? $checkpoint->completed_ids : []);
            $pendingIds     = $params['pending_ids'] ?? ($checkpoint ? $checkpoint->pending_ids : []);
            $processedCount = count($completedIds);
            $progressPct    = $totalRecords > 0 ? round(($processedCount / $totalRecords) * 100, 2) : 0.00;
            $lastProcessed  = $params['last_processed_id'] ?? ($checkpoint ? $checkpoint->last_processed_id : null);
            $status         = $processedCount >= $totalRecords && $totalRecords > 0 ? 'completed' : ($params['status'] ?? 'in_progress');

            if (!$checkpoint) {
                $checkpoint = new ProcessingCheckpoint();
                $checkpoint->started_at = now();
            }

            $checkpoint->idacct            = $idacct;
            $checkpoint->task_type         = $taskType;
            $checkpoint->scope_key         = $scopeKey;
            $checkpoint->total_records     = $totalRecords;
            $checkpoint->processed_count   = $processedCount;
            $checkpoint->progress_pct      = $progressPct;
            $checkpoint->last_processed_id = $lastProcessed;
            $checkpoint->completed_ids     = array_values($completedIds);
            $checkpoint->pending_ids       = array_values($pendingIds);
            $checkpoint->payload_params    = $params['payload_params'] ?? ($checkpoint->payload_params ?? []);
            $checkpoint->status            = $status;
            $checkpoint->last_heartbeat_at = now();

            if ($status === 'completed') {
                $checkpoint->completed_at = now();
            }

            $checkpoint->save();

            return $checkpoint;
        });
    }
}
